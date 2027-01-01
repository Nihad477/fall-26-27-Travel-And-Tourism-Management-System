<?php
/* =====================================================================
   Trip.php  -  Tours for travellers and the trips table (My Trips)
   ---------------------------------------------------------------------
   Owner: Member 2.
   OWNER CHECK: every trip query has traveller_id = ? with the id from
   the SESSION, so a traveller never sees or changes another one's trip.
   ===================================================================== */

const TRIP_STATUSES = ["Requested", "Confirmed", "Completed", "Cancelled"];

/* ---------- Tours for the home page and the booking form ---------- */

// Public search for the home page: only tours of Active guides.
// $tag "" = every type, $budget 0 = any price.
function publicTours(string $keyword, string $tag, int $budget): array
{
    $conn = getConnection();
    $pattern = likePattern($keyword);

    $stmt = mysqli_prepare($conn,
        "SELECT tours.tour_id, tours.name, tours.city, tours.tag, tours.days, tours.seats, tours.price,
                tours.level, tours.summary, users.full_name AS guide_name
         FROM tours JOIN users ON users.user_id = tours.guide_id
         WHERE users.status = 'Active'
           AND (tours.name LIKE ? OR tours.city LIKE ? OR users.full_name LIKE ?)
           AND (? = '' OR tours.tag = ?)
           AND (? = 0 OR tours.price <= ?)
         ORDER BY tours.price");
    mysqli_stmt_bind_param($stmt, "sssssii", $pattern, $pattern, $pattern, $tag, $tag, $budget, $budget);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $tours = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $tours[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $tours;
}

function countPublicTours(): int
{
    $conn = getConnection();
    $result = mysqli_query($conn,
        "SELECT COUNT(*) FROM tours JOIN users ON users.user_id = tours.guide_id WHERE users.status = 'Active'");
    return mysqli_fetch_row($result)[0];
}

// One tour that can be booked (its guide is Active), or null
function findBookableTour(int $tourId): ?array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT tours.tour_id, tours.name, tours.city, tours.days, tours.seats, tours.price
         FROM tours JOIN users ON users.user_id = tours.guide_id
         WHERE tours.tour_id = ? AND users.status = 'Active'");
    mysqli_stmt_bind_param($stmt, "i", $tourId);
    mysqli_stmt_execute($stmt);
    $tour = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $tour ?: null;
}

/* ---------- My Trips ---------- */

// This traveller's trips, with the tour name, city and total cost
function myTripList(int $travellerId, string $keyword, string $status): array
{
    $conn = getConnection();
    $pattern = likePattern($keyword);

    $stmt = mysqli_prepare($conn,
        "SELECT trips.trip_id, trips.start_date, trips.people, trips.status, trips.note,
                tours.name AS tour_name, tours.city, tours.price * trips.people AS cost
         FROM trips JOIN tours ON tours.tour_id = trips.tour_id
         WHERE trips.traveller_id = ?
           AND (tours.name LIKE ? OR tours.city LIKE ?)
           AND (? = '' OR trips.status = ?)
         ORDER BY trips.start_date DESC");
    mysqli_stmt_bind_param($stmt, "issss", $travellerId, $pattern, $pattern, $status, $status);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $trips = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $trips[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $trips;
}

// The three numbers at the top of My Trips
function tripCounts(int $travellerId): array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT COALESCE(SUM(status = 'Requested'), 0) AS requested,
                COALESCE(SUM(status = 'Confirmed'), 0) AS confirmed,
                COALESCE(SUM(status = 'Completed'), 0) AS completed
         FROM trips WHERE traveller_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $travellerId);
    mysqli_stmt_execute($stmt);
    $counts = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $counts;
}

// One trip of this traveller, or null (owner check)
function findMyTrip(int $tripId, int $travellerId): ?array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT trip_id, tour_id, start_date, people, phone, note, status
         FROM trips WHERE trip_id = ? AND traveller_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $tripId, $travellerId);
    mysqli_stmt_execute($stmt);
    $trip = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $trip ?: null;
}

// The checks of the booking form. Returns field => message.
function validateTrip(array $trip, int $editId, int $travellerId): array
{
    $errors = [];
    $tour = findBookableTour((int) $trip["tour_id"]);

    if ($tour === null) {
        $errors["tour_id"] = "Choose a tour.";
    }

    $earliest = date("Y-m-d", strtotime("+3 days"));
    if (!isValidDate($trip["start_date"])) {
        $errors["start_date"] = "Pick a start date.";
    } elseif ($trip["start_date"] < $earliest) {
        $errors["start_date"] = "Book at least 3 days before the trip.";
    } elseif ($trip["start_date"] > date("Y-m-d", strtotime("+1 year"))) {
        $errors["start_date"] = "Book at most one year ahead.";
    }

    if (!isWholeNumber($trip["people"], 1, 10)) {
        $errors["people"] = "1 to 10 people per request.";
    } elseif ($tour !== null && (int) $trip["people"] > $tour["seats"]) {
        $errors["people"] = "This tour has only " . $tour["seats"] . " seats.";
    }

    if (!isValidPhone($trip["phone"])) {
        $errors["phone"] = "Use an 11-digit number like 01712345678.";
    }
    if (strlen($trip["note"]) > 120) {
        $errors["note"] = "At most 120 characters.";
    }

    // The same tour on the same date only once
    if (!isset($errors["tour_id"]) && !isset($errors["start_date"])) {
        $conn = getConnection();
        $stmt = mysqli_prepare($conn,
            "SELECT COUNT(*) FROM trips
             WHERE traveller_id = ? AND tour_id = ? AND start_date = ? AND trip_id <> ? AND status <> 'Cancelled'");
        $tourId = (int) $trip["tour_id"];
        mysqli_stmt_bind_param($stmt, "iisi", $travellerId, $tourId, $trip["start_date"], $editId);
        mysqli_stmt_execute($stmt);
        if (mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0] > 0) {
            $errors["start_date"] = "You already requested this tour on this date.";
        }
        mysqli_stmt_close($stmt);
    }
    return $errors;
}

function addTrip(int $travellerId, array $trip): int
{
    $conn = getConnection();
    $tourId = (int) $trip["tour_id"];
    $people = (int) $trip["people"];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO trips (traveller_id, tour_id, start_date, people, phone, note) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iisiss", $travellerId, $tourId, $trip["start_date"], $people, $trip["phone"], $trip["note"]);
    mysqli_stmt_execute($stmt);
    $newId = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    return $newId;
}

// Only a trip that is still "Requested" can change
function updateTrip(int $tripId, int $travellerId, array $trip): void
{
    $conn = getConnection();
    $tourId = (int) $trip["tour_id"];
    $people = (int) $trip["people"];

    $stmt = mysqli_prepare($conn,
        "UPDATE trips SET tour_id = ?, start_date = ?, people = ?, phone = ?, note = ?
         WHERE trip_id = ? AND traveller_id = ? AND status = 'Requested'");
    mysqli_stmt_bind_param($stmt, "isissii", $tourId, $trip["start_date"], $people, $trip["phone"], $trip["note"],
        $tripId, $travellerId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function deleteTrip(int $tripId, int $travellerId): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "DELETE FROM trips WHERE trip_id = ? AND traveller_id = ? AND status = 'Requested'");
    mysqli_stmt_bind_param($stmt, "ii", $tripId, $travellerId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
