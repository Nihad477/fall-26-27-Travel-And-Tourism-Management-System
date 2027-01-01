<?php

const TOUR_CITIES = ["Sreemangal", "Sylhet", "Saint Martin", "Cox's Bazar", "Bandarban", "Rangamati", "Sundarbans", "Dhaka"];
const TOUR_TAGS = ["Nature", "Beach", "Adventure", "Heritage"];
const TOUR_LEVELS = ["Easy", "Medium", "Tough"];

function searchTours(string $keyword, string $tag, string $level, int $guideId): array
{
    $conn = getConnection();
    $pattern = likePattern($keyword);

    $stmt = mysqli_prepare($conn,
        "SELECT tours.tour_id, tours.guide_id, users.full_name AS guide_name, tours.name, tours.city, tours.tag,
                tours.days, tours.seats, tours.price, tours.level, tours.summary,
                (SELECT COUNT(*) FROM trips WHERE trips.tour_id = tours.tour_id) AS bookings
         FROM tours JOIN users ON users.user_id = tours.guide_id
         WHERE (tours.name LIKE ? OR tours.city LIKE ?)
           AND (? = '' OR tours.tag = ?)
           AND (? = '' OR tours.level = ?)
           AND (? = 0 OR tours.guide_id = ?)
         ORDER BY tours.tour_id");
    mysqli_stmt_bind_param($stmt, "ssssssii", $pattern, $pattern, $tag, $tag, $level, $level, $guideId, $guideId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $tours = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $tours[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $tours;
}

function findTour(int $tourId): ?array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT tour_id, guide_id, name, city, tag, days, seats, price, level, summary FROM tours WHERE tour_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $tourId);
    mysqli_stmt_execute($stmt);
    $tour = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $tour ?: null;
}

function findGuideTour(int $tourId, int $guideId): ?array
{
    $tour = findTour($tourId);
    return ($tour !== null && $tour["guide_id"] === $guideId) ? $tour : null;
}

function guideTours(int $guideId): array
{
    return searchTours("", "", "", $guideId);
}

function isActiveGuide(int $userId): bool
{
    $user = findUser($userId);
    return $user !== null && $user["role"] === "Guide" && $user["status"] === "Active";
}

function lastPlannedDay(int $tourId): int
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT COALESCE(MAX(day_no), 0) FROM itinerary_items WHERE tour_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $tourId);
    mysqli_stmt_execute($stmt);
    $day = mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];
    mysqli_stmt_close($stmt);
    return $day;
}

function validateTour(array $tour, int $editId): array
{
    $errors = [];

    if (!isLengthBetween($tour["name"], 5, 60)) {
        $errors["name"] = "Name needs 5 to 60 characters.";
    } else {
        $conn = getConnection();
        $stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM tours WHERE name = ? AND tour_id <> ?");
        mysqli_stmt_bind_param($stmt, "si", $tour["name"], $editId);
        mysqli_stmt_execute($stmt);
        if (mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0] > 0) {
            $errors["name"] = "A tour with this name already exists.";
        }
        mysqli_stmt_close($stmt);
    }

    if (!in_array($tour["city"], TOUR_CITIES, true)) {
        $errors["city"] = "Choose a city.";
    }
    if (!in_array($tour["tag"], TOUR_TAGS, true)) {
        $errors["tag"] = "Choose a type.";
    }
    if (!isWholeNumber($tour["days"], 1, 15)) {
        $errors["days"] = "1 to 15 days.";
    } elseif ($editId > 0 && (int) $tour["days"] < lastPlannedDay($editId)) {
        $errors["days"] = "The itinerary has stops after day " . $tour["days"] . ". Remove them first.";
    }
    if (!isWholeNumber($tour["seats"], 1, 40)) {
        $errors["seats"] = "1 to 40 seats.";
    }
    if (!isWholeNumber($tour["price"], 500, 100000)) {
        $errors["price"] = "Price must be 500 to 1,00,000 taka.";
    }
    if (!in_array($tour["level"], TOUR_LEVELS, true)) {
        $errors["level"] = "Choose a level.";
    }
    if (!isLengthBetween($tour["summary"], 20, 200)) {
        $errors["summary"] = "Write 20 to 200 characters.";
    }
    return $errors;
}

function addTour(int $guideId, array $tour): int
{
    $conn = getConnection();
    $days = (int) $tour["days"];
    $seats = (int) $tour["seats"];
    $price = (int) $tour["price"];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO tours (guide_id, name, city, tag, days, seats, price, level, summary)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isssiiiss", $guideId, $tour["name"], $tour["city"], $tour["tag"],
        $days, $seats, $price, $tour["level"], $tour["summary"]);
    mysqli_stmt_execute($stmt);
    $newId = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    return $newId;
}

function updateTour(int $tourId, array $tour): void
{
    $conn = getConnection();
    $days = (int) $tour["days"];
    $seats = (int) $tour["seats"];
    $price = (int) $tour["price"];

    $stmt = mysqli_prepare($conn,
        "UPDATE tours SET name = ?, city = ?, tag = ?, days = ?, seats = ?, price = ?, level = ?, summary = ?
         WHERE tour_id = ?");
    mysqli_stmt_bind_param($stmt, "sssiiissi", $tour["name"], $tour["city"], $tour["tag"],
        $days, $seats, $price, $tour["level"], $tour["summary"], $tourId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function countTourBookings(int $tourId): int
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM trips WHERE tour_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $tourId);
    mysqli_stmt_execute($stmt);
    $count = mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];
    mysqli_stmt_close($stmt);
    return $count;
}

function deleteTour(int $tourId): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM tours WHERE tour_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $tourId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
