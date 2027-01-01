<?php

function tourStops(int $tourId): array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT item_id, day_no, TIME_FORMAT(start_time, '%H:%i') AS start_time, activity
         FROM itinerary_items WHERE tour_id = ? ORDER BY day_no, start_time");
    mysqli_stmt_bind_param($stmt, "i", $tourId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $stops = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $stops[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $stops;
}

function validateStop(array $stop, array $tour, array $stops): array
{
    $errors = [];

    if (!isWholeNumber($stop["day_no"], 1, (int) $tour["days"])) {
        $errors["day_no"] = "This tour has days 1 to " . $tour["days"] . ".";
    }
    if (preg_match("/^([01][0-9]|2[0-3]):[0-5][0-9]$/", $stop["start_time"]) !== 1) {
        $errors["start_time"] = "Pick a time.";
    }
    if (!isLengthBetween($stop["activity"], 3, 100)) {
        $errors["activity"] = "Describe the activity (3 to 100 characters).";
    }

    
    foreach ($stops as $old) {
        if ((string) $old["day_no"] === $stop["day_no"] && $old["start_time"] === $stop["start_time"]) {
            $errors["start_time"] = "Day " . $stop["day_no"] . " already has a stop at " . $stop["start_time"] . ".";
        }
    }
    return $errors;
}

function addStop(int $tourId, array $stop): void
{
    $conn = getConnection();
    $day = (int) $stop["day_no"];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO itinerary_items (tour_id, day_no, start_time, activity) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiss", $tourId, $day, $stop["start_time"], $stop["activity"]);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function deleteStop(int $itemId, int $guideId): bool
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "DELETE itinerary_items FROM itinerary_items
         JOIN tours ON tours.tour_id = itinerary_items.tour_id
         WHERE itinerary_items.item_id = ? AND tours.guide_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $itemId, $guideId);
    mysqli_stmt_execute($stmt);
    $deleted = mysqli_stmt_affected_rows($stmt) > 0;
    mysqli_stmt_close($stmt);
    return $deleted;
}
