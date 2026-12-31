<?php
/* =====================================================================
   Signup.php  -  Creating a new account (sign up page)
   ---------------------------------------------------------------------
   Owner: Member 4.
   One new account = one row in users + one row in travellers, guides
   or providers. Both are saved in ONE transaction: if the second
   INSERT fails, the first one is undone too.
   ===================================================================== */

const SIGNUP_ROLES = ["Traveller", "Guide", "Provider"];     // no Admin here
const CITIES = ["Dhaka", "Chattogram", "Sylhet", "Khulna", "Rajshahi", "Barishal", "Rangpur", "Mymensingh"];
const TRIP_TYPES = ["Nature", "Beach", "Adventure", "Heritage"];
const REGIONS = ["Sylhet division", "Chattogram hill tracts", "Cox's Bazar coast", "Sundarbans", "Dhaka city"];
const LANGUAGES = ["Bangla", "English", "Hindi", "Chinese"];
const OFFERS = ["Hotel", "Transport", "Both"];

// true when a row of $table already has $value in $column.
// $table and $column come from our own code, never from the user.
function signupValueExists(string $table, string $column, string $value): bool
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM " . $table . " WHERE " . $column . " = ?");
    mysqli_stmt_bind_param($stmt, "s", $value);
    mysqli_stmt_execute($stmt);
    $count = mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];
    mysqli_stmt_close($stmt);
    return $count > 0;
}

// Used by api/usernames.php (the live check) and by validateSignup()
function isUsernameFree(string $username): bool
{
    return !signupValueExists("users", "username", $username);
}

// TG-12345 or TRD-123456: the start, then exactly $digits numbers
function isCodeLike(string $code, string $start, int $digits): bool
{
    return preg_match("/^" . $start . "[0-9]{" . $digits . "}$/", $code) === 1;
}

// The PHP checks of the sign up form. Returns field => message.
// The field names are the ids in the form, so each message stands beside its field.
function validateSignup(array $form): array
{
    $errors = [];
    $role = $form["role"];

    if (!in_array($role, SIGNUP_ROLES, true)) {
        $errors["rolePicker"] = "Please choose how you want to join.";
    }

    if (!isLengthBetween($form["full_name"], 3, 60) || !isValidName($form["full_name"])) {
        $errors["fullName"] = "Write your full name: 3 to 60 letters, spaces and dots.";
    }

    if (!isValidUsername($form["username"])) {
        $errors["userName"] = "4 to 15 letters, numbers or _ (no spaces).";
    } elseif (!isUsernameFree($form["username"])) {
        $errors["userName"] = "This username is taken. Try another one.";
    }

    if (!isValidEmail($form["email"]) || strlen($form["email"]) > 100) {
        $errors["email"] = "Write a valid email like name@mail.com.";
    } elseif (signupValueExists("users", "email", $form["email"])) {
        $errors["email"] = "An account already uses this email.";
    }

    if (!isValidPhone($form["phone"])) {
        $errors["phone"] = "Use an 11-digit number like 01712345678.";
    }

    // Travellers from 12 years, guides and providers from 18
    $minAge = $role === "Traveller" ? 12 : 18;
    $latestBirth = date("Y-m-d", strtotime("-" . $minAge . " years"));
    if (!isValidDate($form["birth_date"]) || $form["birth_date"] < "1920-01-01") {
        $errors["birthDate"] = "Please pick your date of birth.";
    } elseif ($form["birth_date"] > $latestBirth) {
        $errors["birthDate"] = "You must be at least " . $minAge . " years old for this role.";
    }

    if (strlen($form["password"]) < 8 || strlen($form["password"]) > 72) {
        $errors["password"] = "Password needs 8 to 72 characters.";
    } elseif (preg_match("/[0-9]/", $form["password"]) !== 1) {
        $errors["password"] = "Add at least one number to your password.";
    }
    if ($form["confirm"] !== $form["password"]) {
        $errors["confirmPass"] = "Both passwords must be the same.";
    }

    if ($role === "Traveller") {
        if (!in_array($form["home_city"], CITIES, true)) {
            $errors["homeCity"] = "Choose your home city.";
        }
        if ($form["trip_types"] === "") {
            $errors["tripTypes"] = "Pick at least one kind of trip.";
        }
    }

    if ($role === "Guide") {
        if (!isCodeLike($form["licence_no"], "TG-", 5)) {
            $errors["licenseNo"] = "Licence looks like TG-12345.";
        } elseif (signupValueExists("guides", "licence_no", $form["licence_no"])) {
            $errors["licenseNo"] = "This licence is already registered.";
        }
        if (!isWholeNumber($form["years_exp"], 0, 40)) {
            $errors["yearsExp"] = "Write a number from 0 to 40.";
        }
        if (!in_array($form["region"], REGIONS, true)) {
            $errors["region"] = "Choose your main region.";
        }
        if ($form["languages"] === "") {
            $errors["languages"] = "Pick at least one language.";
        }
    }

    if ($role === "Provider") {
        if (!isLengthBetween($form["business_name"], 3, 60)) {
            $errors["businessName"] = "Write your business name (3 to 60 characters).";
        }
        if (!isCodeLike($form["trade_no"], "TRD-", 6)) {
            $errors["tradeNo"] = "Trade licence looks like TRD-123456.";
        } elseif (signupValueExists("providers", "trade_no", $form["trade_no"])) {
            $errors["tradeNo"] = "This trade licence is already registered.";
        }
        if (!in_array($form["offer_type"], OFFERS, true)) {
            $errors["partnerType"] = "Tell us what you offer.";
        }
        if (!isLengthBetween($form["address"], 10, 150)) {
            $errors["address"] = "Write the full address (10 to 150 characters).";
        }
    }

    if ($form["agree"] !== "yes") {
        $errors["agreeBox"] = "You need to accept the terms.";
    }
    return $errors;
}

// Saves the account and returns the new user_id
function createAccount(array $form): int
{
    $conn = getConnection();

    // A traveller can start now. A guide or provider waits for the admin.
    $status = $form["role"] === "Traveller" ? "Active" : "Pending";
    // A provider's account carries the business name, like "Royal Beach Resort"
    $name = $form["role"] === "Provider" ? $form["business_name"] : $form["full_name"];
    $hash = password_hash($form["password"], PASSWORD_DEFAULT);

    mysqli_begin_transaction($conn);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO users (full_name, username, email, phone, birth_date, password_hash, role, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssssss", $name, $form["username"], $form["email"], $form["phone"],
        $form["birth_date"], $hash, $form["role"], $status);
    mysqli_stmt_execute($stmt);
    $userId = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    if ($form["role"] === "Traveller") {
        $stmt = mysqli_prepare($conn, "INSERT INTO travellers (user_id, home_city, trip_types) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iss", $userId, $form["home_city"], $form["trip_types"]);
    } elseif ($form["role"] === "Guide") {
        $years = (int) $form["years_exp"];
        $stmt = mysqli_prepare($conn,
            "INSERT INTO guides (user_id, licence_no, years_exp, region, languages) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isiss", $userId, $form["licence_no"], $years, $form["region"], $form["languages"]);
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO providers (user_id, trade_no, offer_type, address) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isss", $userId, $form["trade_no"], $form["offer_type"], $form["address"]);
    }
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    mysqli_commit($conn);
    return $userId;
}
