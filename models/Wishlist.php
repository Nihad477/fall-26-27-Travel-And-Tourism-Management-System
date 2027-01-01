<?php
/* =====================================================================
   Wishlist.php  -  The wishlist table (Wishlist Board)
   ---------------------------------------------------------------------
   Owner: Member 2.
   Three lanes: Dream -> Planned -> Visited. Every query has
   traveller_id = ? from the session (owner check).
   ===================================================================== */

const STAGES = ["Dream", "Planned", "Visited"];

function myWishes(int $travellerId): array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT wish_id, place, country, stage FROM wishlist WHERE traveller_id = ? ORDER BY wish_id");
    mysqli_stmt_bind_param($stmt, "i", $travellerId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $wishes = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $wishes[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $wishes;
}

function findMyWish(int $wishId, int $travellerId): ?array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT wish_id, place, stage FROM wishlist WHERE wish_id = ? AND traveller_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $wishId, $travellerId);
    mysqli_stmt_execute($stmt);
    $wish = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $wish ?: null;
}

// The checks of the add form. Returns field => message.
function validateWish(array $wish, int $travellerId): array
{
    $errors = [];

    if (!isLengthBetween($wish["place"], 2, 40)) {
        $errors["place"] = "Write the place name (2 to 40 characters).";
    } else {
        $conn = getConnection();
        $stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM wishlist WHERE traveller_id = ? AND place = ?");
        mysqli_stmt_bind_param($stmt, "is", $travellerId, $wish["place"]);
        mysqli_stmt_execute($stmt);
        if (mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0] > 0) {
            $errors["place"] = $wish["place"] . " is already on your board.";
        }
        mysqli_stmt_close($stmt);
    }

    if (!isLengthBetween($wish["country"], 2, 30) || preg_match("/^[a-zA-Z ]+$/", $wish["country"]) !== 1) {
        $errors["country"] = "Country: 2 to 30 letters only.";
    }
    if (!in_array($wish["stage"], STAGES, true)) {
        $errors["stage"] = "Choose a lane.";
    }
    return $errors;
}

function addWish(int $travellerId, array $wish): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "INSERT INTO wishlist (traveller_id, place, country, stage) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isss", $travellerId, $wish["place"], $wish["country"], $wish["stage"]);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function setWishStage(int $wishId, int $travellerId, string $stage): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "UPDATE wishlist SET stage = ? WHERE wish_id = ? AND traveller_id = ?");
    mysqli_stmt_bind_param($stmt, "sii", $stage, $wishId, $travellerId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function deleteWish(int $wishId, int $travellerId): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM wishlist WHERE wish_id = ? AND traveller_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $wishId, $travellerId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
