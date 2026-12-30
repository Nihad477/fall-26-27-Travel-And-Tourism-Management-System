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
