<?php
/* =====================================================================
   User.php  -  The users table
   ---------------------------------------------------------------------
   A model holds all the SQL. Every query with a value from the user is a
   PREPARED STATEMENT: the SQL and the value travel separately, so the
   value can never change the SQL (no SQL injection).
   ===================================================================== */

// One user by id, or null. Used by currentUser() on every page.
function findUser(int $userId): ?array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT user_id, full_name, username, email, role, status FROM users WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return $user ?: null;
}

/* ---------------------------------------------------------------------
   ACCOUNTS PAGE (admin): read, search, add, edit, delete
   --------------------------------------------------------------------- */

// The roles and statuses an account can have (the ENUMs of the users table)
const ROLES = ["Admin", "Traveller", "Guide", "Provider"];
const STATUSES = ["Active", "Pending", "Suspended", "Rejected"];

// Live search for the accounts table. Empty filters match everything.
// Only the columns the table shows: the password hash never leaves the server.
function searchUsers(string $keyword, string $role, string $status): array
{
    $conn = getConnection();
    $pattern = likePattern($keyword);

    $stmt = mysqli_prepare($conn,
        "SELECT user_id, full_name, username, email, role, status, DATE(created_at) AS joined
         FROM users
         WHERE (full_name LIKE ? OR username LIKE ? OR email LIKE ?)
           AND (? = '' OR role = ?)
           AND (? = '' OR status = ?)
         ORDER BY user_id");
    mysqli_stmt_bind_param($stmt, "sssssss", $pattern, $pattern, $pattern, $role, $role, $status, $status);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $users = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $users;
}

// The five numbers at the top of the page
function countUsers(): array
{
    $conn = getConnection();
    $result = mysqli_query($conn,
        "SELECT COUNT(*) AS total,
                SUM(role = 'Traveller') AS travellers,
                SUM(role = 'Guide') AS guides,
                SUM(role = 'Provider') AS providers,
                SUM(status = 'Pending') AS pending
         FROM users");
    return mysqli_fetch_assoc($result);
}

// true when another account (not $exceptId) already has this value
function isUserValueTaken(string $column, string $value, int $exceptId): bool
{
    $conn = getConnection();
    // $column is never typed by the user: it is "username" or "email" from our own code
    $sql = $column === "email"
        ? "SELECT COUNT(*) FROM users WHERE email = ? AND user_id <> ?"
        : "SELECT COUNT(*) FROM users WHERE username = ? AND user_id <> ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $value, $exceptId);
    mysqli_stmt_execute($stmt);
    $count = mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];
    mysqli_stmt_close($stmt);
    return $count > 0;
}

// The PHP checks of the Add / Edit form. Returns field => message.
// $editId = 0 when adding. JavaScript checks the same rules first.
function validateAccount(array $account, int $editId): array
{
    $errors = [];

    if (!isLengthBetween($account["full_name"], 3, 60) || !isValidName($account["full_name"])) {
        $errors["full_name"] = "3 to 60 letters, spaces or dots.";
    }

    if (!isValidUsername($account["username"])) {
        $errors["username"] = "4 to 15 letters, numbers or _.";
    } elseif (isUserValueTaken("username", $account["username"], $editId)) {
        $errors["username"] = "Username already used.";
    }

    if (!isValidEmail($account["email"]) || strlen($account["email"]) > 100) {
        $errors["email"] = "Write a valid email.";
    } elseif (isUserValueTaken("email", $account["email"], $editId)) {
        $errors["email"] = "Email already used.";
    }

    // A new account needs a password. When editing, empty = keep the old one.
    $password = $account["password"];
    if (($editId === 0 || $password !== "") && !isLengthBetween($password, 6, 72)) {
        $errors["password"] = "At least 6 characters.";
    }

    if (!in_array($account["role"], ROLES, true)) {
        $errors["role"] = "Choose a role.";
    }
    if (!in_array($account["status"], STATUSES, true)) {
        $errors["status"] = "Choose a status.";
    }

    // The admin cannot lock themselves out
    if ($editId === currentUserId()) {
        $me = findUser($editId);
        if ($account["role"] !== $me["role"] || $account["status"] !== $me["status"]) {
            $errors["role"] = "You cannot change your own role or status.";
        }
    }
    return $errors;
}

function addUser(array $account): int
{
    $conn = getConnection();
    $hash = password_hash($account["password"], PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO users (full_name, username, email, password_hash, role, status) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssss", $account["full_name"], $account["username"], $account["email"],
        $hash, $account["role"], $account["status"]);
    mysqli_stmt_execute($stmt);
    $newId = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    return $newId;
}

function updateUser(int $userId, array $account): void
{
    $conn = getConnection();

    $stmt = mysqli_prepare($conn,
        "UPDATE users SET full_name = ?, username = ?, email = ?, role = ?, status = ? WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "sssssi", $account["full_name"], $account["username"], $account["email"],
        $account["role"], $account["status"], $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // A new password only when the admin typed one
    if ($account["password"] !== "") {
        $hash = password_hash($account["password"], PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "UPDATE users SET password_hash = ? WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "si", $hash, $userId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

// "" when the account can be deleted, otherwise the reason why not.
// Some rows point to the account and must not be lost (the foreign keys).
function whyCannotDelete(int $userId): string
{
    if ($userId === currentUserId()) {
        return "You cannot delete the account you are signed in with.";
    }

    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT (SELECT COUNT(*) FROM decisions WHERE admin_id = ?)
              + (SELECT COUNT(*) FROM promo_codes WHERE created_by = ?) AS admin_rows,
                (SELECT COUNT(*) FROM trips JOIN tours ON tours.tour_id = trips.tour_id
                 WHERE tours.guide_id = ?) AS bookings");
    mysqli_stmt_bind_param($stmt, "iii", $userId, $userId, $userId);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if ($row["admin_rows"] > 0) {
        return "This admin made decisions or promo codes. Suspend the account instead.";
    }
    if ($row["bookings"] > 0) {
        return "Travellers have booked this guide's tours. Suspend the account instead.";
    }
    return "";
}

function deleteUser(int $userId): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

/* ---------------------------------------------------------------------
   APPROVAL DESK (admin)
   --------------------------------------------------------------------- */

// Every Pending account, with the sign-up details a guide or provider gave
function pendingAccounts(): array
{
    $conn = getConnection();
    $result = mysqli_query($conn,
        "SELECT users.user_id, users.full_name, users.email, users.role,
                DATEDIFF(CURDATE(), users.created_at) AS waiting_days,
                guides.licence_no, guides.years_exp, guides.region,
                providers.trade_no, providers.offer_type, providers.address
         FROM users
         LEFT JOIN guides    ON guides.user_id = users.user_id
         LEFT JOIN providers ON providers.user_id = users.user_id
         WHERE users.status = 'Pending'
         ORDER BY users.created_at");

    $accounts = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $accounts[] = $row;
    }
    return $accounts;
}

function setUserStatus(int $userId, string $status): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "UPDATE users SET status = ? WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $userId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
