<?php
/* =====================================================================
   Bus.php  -  The buses and seat_bookings tables (Bus Seat Map)
   ---------------------------------------------------------------------
   Owner: Member 4.
   seat_bookings has PRIMARY KEY (bus_id, seat_no): MySQL itself makes
   sure one seat of one bus can never be sold twice.
   OWNER CHECK: a bus is used only if provider_id = the id in the session.
   ===================================================================== */

const MAX_SEATS_PER_PASSENGER = 4;

// This provider's buses, the next departure first
function providerBuses(int $providerId): array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT bus_id, name, route, travel_date, TIME_FORMAT(depart_time, '%h:%i %p') AS depart_time, fare, total_seats
         FROM buses WHERE provider_id = ? ORDER BY travel_date, depart_time");
    mysqli_stmt_bind_param($stmt, "i", $providerId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $buses = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $buses[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $buses;
}

// The sold seats of one bus: $sold[5] = ["seat_no" => 5, "passenger_name" => ..., "phone" => ...]
function soldSeats(int $busId): array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT seat_no, passenger_name, phone FROM seat_bookings WHERE bus_id = ? ORDER BY seat_no");
    mysqli_stmt_bind_param($stmt, "i", $busId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $sold = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $sold[$row["seat_no"]] = $row;
    }
    mysqli_stmt_close($stmt);
    return $sold;
}

// "3,4,7" from the hidden field -> [3, 4, 7]. Anything that is not a seat number is dropped.
function readSeatList(string $text): array
{
    $seats = [];
    foreach (explode(",", $text) as $part) {
        if (isWholeNumber(trim($part), 1, 60) && !in_array((int) $part, $seats, true)) {
            $seats[] = (int) $part;
        }
    }
    return $seats;
}

// The checks of the "Sell tickets" form. Returns field id => message.
function validateTickets(array $ticket, array $bus, array $sold): array
{
    $errors = [];
    $seats = $ticket["seats"];

    if (count($seats) === 0) {
        $errors["seatGrid"] = "Click at least one free seat on the map.";
    } elseif (count($seats) > MAX_SEATS_PER_PASSENGER) {
        $errors["seatGrid"] = "One passenger can buy up to " . MAX_SEATS_PER_PASSENGER . " seats.";
    } else {
        foreach ($seats as $seat) {
            if ($seat > $bus["total_seats"]) {
                $errors["seatGrid"] = "This bus has seats 1 to " . $bus["total_seats"] . ".";
            } elseif (isset($sold[$seat])) {
                $errors["seatGrid"] = "Seat " . $seat . " was just sold. Pick another one.";
            }
        }
    }

    if (!isLengthBetween($ticket["passenger"], 3, 40) || !isValidName($ticket["passenger"])) {
        $errors["passenger"] = "Write the passenger's name (letters only).";
    }
    if (!isValidPhone($ticket["phone"])) {
        $errors["passPhone"] = "Use an 11-digit number like 01712345678.";
    }
    return $errors;
}

// All seats of one sale are saved together, or none of them
function sellSeats(int $busId, array $ticket): void
{
    $conn = getConnection();
    mysqli_begin_transaction($conn);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO seat_bookings (bus_id, seat_no, passenger_name, phone) VALUES (?, ?, ?, ?)");
    foreach ($ticket["seats"] as $seat) {
        mysqli_stmt_bind_param($stmt, "iiss", $busId, $seat, $ticket["passenger"], $ticket["phone"]);
        mysqli_stmt_execute($stmt);
    }
    mysqli_stmt_close($stmt);

    mysqli_commit($conn);
}

function cancelSeat(int $busId, int $seat): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM seat_bookings WHERE bus_id = ? AND seat_no = ?");
    mysqli_stmt_bind_param($stmt, "ii", $busId, $seat);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
