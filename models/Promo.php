<?php
/* =====================================================================
   Promo.php  -  The promo_codes table (Promo Codes, admin)
   ---------------------------------------------------------------------
   The state (Upcoming, Active, Expired) is worked out from today's date,
   so it is never out of date and never stored.
   ===================================================================== */

function allPromos(): array
{
    $conn = getConnection();
    $result = mysqli_query($conn,
        "SELECT promo_id, code, percent, starts_on, ends_on, note,
                CASE WHEN CURDATE() < starts_on THEN 'Upcoming'
                     WHEN CURDATE() > ends_on THEN 'Expired'
                     ELSE 'Active' END AS state
         FROM promo_codes ORDER BY starts_on DESC");

    $promos = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $promos[] = $row;
    }
    return $promos;
}

// One code with its state, or null. Used by the tester (api/promos.php).
function findPromoByCode(string $code): ?array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT promo_id, code, percent,
                CASE WHEN CURDATE() < starts_on THEN 'Upcoming'
                     WHEN CURDATE() > ends_on THEN 'Expired'
                     ELSE 'Active' END AS state
         FROM promo_codes WHERE code = ?");
    mysqli_stmt_bind_param($stmt, "s", $code);
    mysqli_stmt_execute($stmt);
    $promo = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $promo ?: null;
}

// The checks of the add form. Returns field => message.
function validatePromo(array $promo): array
{
    $errors = [];

    if (preg_match("/^[A-Z0-9]{4,12}$/", $promo["code"]) !== 1) {
        $errors["code"] = "4 to 12 capital letters or numbers.";
    } elseif (findPromoByCode($promo["code"]) !== null) {
        $errors["code"] = "This code already exists.";
    }
    if (!isWholeNumber($promo["percent"], 5, 50)) {
        $errors["percent"] = "Discount must be 5 to 50.";
    }
    if (!isValidDate($promo["starts_on"])) {
        $errors["starts_on"] = "Pick a start date.";
    }
    if (!isValidDate($promo["ends_on"])) {
        $errors["ends_on"] = "Pick an end date.";
    } elseif (isValidDate($promo["starts_on"]) && $promo["ends_on"] < $promo["starts_on"]) {
        $errors["ends_on"] = "End date must be after the start date.";
    }
    if (strlen($promo["note"]) > 80) {
        $errors["note"] = "At most 80 characters.";
    }
    return $errors;
}

function addPromo(array $promo): void
{
    $conn = getConnection();
    $percent = (int) $promo["percent"];
    $adminId = currentUserId();

    $stmt = mysqli_prepare($conn,
        "INSERT INTO promo_codes (code, percent, starts_on, ends_on, note, created_by) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sisssi", $promo["code"], $percent, $promo["starts_on"], $promo["ends_on"],
        $promo["note"], $adminId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function deletePromo(int $promoId): ?string
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT code FROM promo_codes WHERE promo_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $promoId);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_row(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    if ($row === null) {
        return null;
    }

    $stmt = mysqli_prepare($conn, "DELETE FROM promo_codes WHERE promo_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $promoId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $row[0];
}
