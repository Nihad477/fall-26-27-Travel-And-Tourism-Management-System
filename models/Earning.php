<?php

const GUIDE_SHARE = 0.8;

function waitingTrips(int $guideId): array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT trips.trip_id, trips.start_date, trips.people, trips.note, tours.name AS tour_name,
                tours.seats, tours.price * trips.people AS value, users.full_name AS traveller
         FROM trips
         JOIN tours ON tours.tour_id = trips.tour_id
         JOIN users ON users.user_id = trips.traveller_id
         WHERE tours.guide_id = ? AND trips.status = 'Requested'
         ORDER BY trips.start_date");
    mysqli_stmt_bind_param($stmt, "i", $guideId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $trips = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $trips[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $trips;
}

function paidTrips(int $guideId, string $month, string $status): array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT trips.trip_id, trips.start_date, trips.people, trips.status, tours.name AS tour_name,
                tours.price * trips.people AS value, users.full_name AS traveller
         FROM trips
         JOIN tours ON tours.tour_id = trips.tour_id
         JOIN users ON users.user_id = trips.traveller_id
         WHERE tours.guide_id = ?
           AND trips.status IN ('Confirmed', 'Completed')
           AND (? = '' OR DATE_FORMAT(trips.start_date, '%Y-%m') = ?)
           AND (? = '' OR trips.status = ?)
         ORDER BY trips.start_date DESC");
    mysqli_stmt_bind_param($stmt, "issss", $guideId, $month, $month, $status, $status);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $trips = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $trips[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $trips;
}

function paidMonths(int $guideId): array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT DISTINCT DATE_FORMAT(trips.start_date, '%Y-%m') AS month
         FROM trips JOIN tours ON tours.tour_id = trips.tour_id
         WHERE tours.guide_id = ? AND trips.status IN ('Confirmed', 'Completed')
         ORDER BY month DESC");
    mysqli_stmt_bind_param($stmt, "i", $guideId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $months = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $months[] = $row["month"];
    }
    mysqli_stmt_close($stmt);
    return $months;
}

function findGuideTrip(int $tripId, int $guideId): ?array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT trips.trip_id, trips.status, trips.start_date, tours.name AS tour_name, users.full_name AS traveller
         FROM trips
         JOIN tours ON tours.tour_id = trips.tour_id
         JOIN users ON users.user_id = trips.traveller_id
         WHERE trips.trip_id = ? AND tours.guide_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $tripId, $guideId);
    mysqli_stmt_execute($stmt);
    $trip = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $trip ?: null;
}

function nextTripStatus(array $trip, string $action): string
{
    if ($action === "confirm" && $trip["status"] === "Requested") {
        return "Confirmed";
    }
    if ($action === "cancel" && $trip["status"] === "Requested") {
        return "Cancelled";
    }
    if ($action === "complete" && $trip["status"] === "Confirmed" && $trip["start_date"] <= date("Y-m-d")) {
        return "Completed";
    }
    return "";
}

function setTripStatus(int $tripId, string $status): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "UPDATE trips SET status = ? WHERE trip_id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $tripId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
