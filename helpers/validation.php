<?php
/* =====================================================================
   validation.php  -  Reading, cleaning and checking user input
   ---------------------------------------------------------------------
   clean     when data comes in   -> test_input()
   validate  before data is used  -> the is...() functions + the models
   escape    when data goes out   -> htmlspecialchars() in the views
   JavaScript checks the same rules first to help the user, but these
   PHP checks are the ones that protect the system.
   ===================================================================== */

// The cleaning function from the lecture
function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

// One text value from a POST form, cleaned. "" when it is missing.
function postValue(string $name): string
{
    $value = $_POST[$name] ?? "";
    return is_string($value) ? test_input($value) : "";
}

// The same for the address bar, e.g. index.php?page=trips&edit=3
function getValue(string $name): string
{
    $value = $_GET[$name] ?? "";
    return is_string($value) ? test_input($value) : "";
}

// Passwords are read exactly as typed (no trim)
function postPassword(string $name): string
{
    $value = $_POST[$name] ?? "";
    return is_string($value) ? $value : "";
}

// Ticked checkboxes, name="languages[]", as one text: "Bangla, English".
// Only values from the allowed list are kept.
function postCheckboxes(string $name, array $allowed): string
{
    $ticked = $_POST[$name] ?? [];
    if (!is_array($ticked)) {
        return "";
    }
    $kept = [];
    foreach ($allowed as $option) {
        if (in_array($option, $ticked, true)) {
            $kept[] = $option;
        }
    }
    return implode(", ", $kept);
}

/* ---------- Checks: each one answers true or false ---------- */

function isLengthBetween(string $text, int $min, int $max): bool
{
    return strlen($text) >= $min && strlen($text) <= $max;
}

// Letters, space, dot, hyphen and apostrophe ("Md. Karim", "O'Neil")
function isValidName(string $name): bool
{
    return preg_match("/^[a-zA-Z-' .]+$/", $name) === 1;
}

// 4 to 15 letters, numbers or _ (the same rule as isUsername() in common.js)
function isValidUsername(string $username): bool
{
    return preg_match("/^[a-zA-Z0-9_]{4,15}$/", $username) === 1;
}

function isValidEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Bangladeshi mobile number: 11 digits that start with 01
function isValidPhone(string $phone): bool
{
    return preg_match("/^01[0-9]{9}$/", $phone) === 1;
}

// A whole number from $min to $max ("12abc", "3.5" and "" are false)
function isWholeNumber(string $value, int $min, int $max): bool
{
    $number = filter_var($value, FILTER_VALIDATE_INT);
    return $number !== false && $number >= $min && $number <= $max;
}

// A real date written as YYYY-MM-DD (what <input type="date"> sends)
function isValidDate(string $date): bool
{
    if (preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $date) !== 1) {
        return false;
    }
    $parts = explode("-", $date);
    return checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0]);
}

// What the user typed, ready for LIKE: "sea" becomes "%sea%"
function likePattern(string $keyword): string
{
    return "%" . addcslashes($keyword, "%_\\") . "%";
}
