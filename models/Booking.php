<?php
/* =====================================================================
   Booking.php  -  Room requests and the room calendar (service provider)
   ---------------------------------------------------------------------
   Owner: Member 4.
   A night is TAKEN when an Accepted request covers it:
       check_in <= night < check_in + nights
   or when the provider BLOCKED it by hand (blocked_nights table).
   OWNER CHECK: every query joins rooms and checks provider_id = ? from
   the session.
   ===================================================================== */

const REQUEST_STATUSES = ["Waiting", "Accepted", "Declined"];

/* ---------- Booking Requests ---------- */

function providerRequests(int $providerId, string $keyword, string $status): array
{
    $conn = getConnection();
    $pattern = likePattern($keyword);

    $stmt = mysqli_prepare($conn,
        "SELECT room_requests.request_id, room_requests.check_in, room_requests.nights, room_requests.guests,
                room_requests.status, rooms.title, rooms.max_guests, rooms.price * room_requests.nights AS bill,
                users.full_name AS guest
         FROM room_requests
         JOIN rooms ON rooms.room_id = room_requests.room_id
         JOIN users ON users.user_id = room_requests.traveller_id
         WHERE rooms.provider_id = ?
           AND (users.full_name LIKE ? OR rooms.title LIKE ?)
           AND (? = '' OR room_requests.status = ?)
         ORDER BY FIELD(room_requests.status, 'Waiting', 'Accepted', 'Declined'), room_requests.check_in");
    mysqli_stmt_bind_param($stmt, "issss", $providerId, $pattern, $pattern, $status, $status);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $requests = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $requests[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $requests;
}

// The four numbers at the top of the page
function requestCounts(int $providerId): array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT COALESCE(SUM(room_requests.status = 'Waiting'), 0) AS waiting,
                COALESCE(SUM(room_requests.status = 'Accepted'), 0) AS accepted,
                COALESCE(SUM(room_requests.status = 'Declined'), 0) AS declined,
                COALESCE(SUM(IF(room_requests.status = 'Accepted', rooms.price * room_requests.nights, 0)), 0) AS income
         FROM room_requests JOIN rooms ON rooms.room_id = room_requests.room_id
         WHERE rooms.provider_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $providerId);
    mysqli_stmt_execute($stmt);
    $counts = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $counts;
}

// One request with its room, only if the room is this provider's
function findProviderRequest(int $requestId, int $providerId): ?array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT room_requests.request_id, room_requests.room_id, room_requests.check_in, room_requests.nights,
                room_requests.guests, room_requests.status, rooms.title, rooms.max_guests,
                rooms.status AS room_status, users.full_name AS guest
         FROM room_requests
         JOIN rooms ON rooms.room_id = room_requests.room_id
         JOIN users ON users.user_id = room_requests.traveller_id
         WHERE room_requests.request_id = ? AND rooms.provider_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $requestId, $providerId);
    mysqli_stmt_execute($stmt);
    $request = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $request ?: null;
}

// How many nights from $start (for $nights nights) are already taken
function countTakenNights(int $roomId, string $start, int $nights): int
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT (SELECT COUNT(*) FROM room_requests
                 WHERE room_id = ? AND status = 'Accepted'
                   AND check_in < DATE_ADD(?, INTERVAL ? DAY)
                   AND DATE_ADD(check_in, INTERVAL nights DAY) > ?)
              + (SELECT COUNT(*) FROM blocked_nights
                 WHERE room_id = ? AND night >= ? AND night < DATE_ADD(?, INTERVAL ? DAY))");
    mysqli_stmt_bind_param($stmt, "isisissi", $roomId, $start, $nights, $start, $roomId, $start, $start, $nights);
    mysqli_stmt_execute($stmt);
    $count = mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];
    mysqli_stmt_close($stmt);
    return $count;
}

// "" when the request can be accepted, otherwise why not
function whyCannotAccept(array $request): string
{
    if ($request["status"] !== "Waiting") {
        return "This request was already answered.";
    }
    if ($request["room_status"] === "Closed") {
        return $request["title"] . " is closed. Open it first or decline.";
    }
    if ($request["guests"] > $request["max_guests"]) {
        return $request["title"] . " takes only " . $request["max_guests"] . " guests, this request has " . $request["guests"] . ".";
    }
    if (countTakenNights($request["room_id"], $request["check_in"], $request["nights"]) > 0) {
        return $request["title"] . " is already booked or blocked on some of these nights.";
    }
    return "";
}

function setRequestStatus(int $requestId, string $status): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "UPDATE room_requests SET status = ? WHERE request_id = ? AND status = 'Waiting'");
    mysqli_stmt_bind_param($stmt, "si", $status, $requestId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

/* ---------- Room Calendar ---------- */

// The nights of one week: $taken["3|2027-01-05"] = "Booked" or "Blocked"
function takenNights(int $providerId, string $firstDay, string $lastDay): array
{
    $conn = getConnection();
    $taken = [];

    // Nights the provider blocked by hand
    $stmt = mysqli_prepare($conn,
        "SELECT blocked_nights.room_id, blocked_nights.night
         FROM blocked_nights JOIN rooms ON rooms.room_id = blocked_nights.room_id
         WHERE rooms.provider_id = ? AND blocked_nights.night BETWEEN ? AND ?");
    mysqli_stmt_bind_param($stmt, "iss", $providerId, $firstDay, $lastDay);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $taken[$row["room_id"] . "|" . $row["night"]] = "Blocked";
    }
    mysqli_stmt_close($stmt);

    // Nights of accepted requests: every night from check_in, nights long
    $stmt = mysqli_prepare($conn,
        "SELECT room_requests.room_id, room_requests.check_in, room_requests.nights
         FROM room_requests JOIN rooms ON rooms.room_id = room_requests.room_id
         WHERE rooms.provider_id = ? AND room_requests.status = 'Accepted'
           AND room_requests.check_in <= ? AND DATE_ADD(room_requests.check_in, INTERVAL room_requests.nights DAY) > ?");
    mysqli_stmt_bind_param($stmt, "iss", $providerId, $lastDay, $firstDay);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        for ($i = 0; $i < $row["nights"]; $i++) {
            $night = date("Y-m-d", strtotime($row["check_in"] . " +" . $i . " days"));
            $taken[$row["room_id"] . "|" . $night] = "Booked";
        }
    }
    mysqli_stmt_close($stmt);

    return $taken;
}

function isNightBlocked(int $roomId, string $night): bool
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM blocked_nights WHERE room_id = ? AND night = ?");
    mysqli_stmt_bind_param($stmt, "is", $roomId, $night);
    mysqli_stmt_execute($stmt);
    $count = mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];
    mysqli_stmt_close($stmt);
    return $count > 0;
}

// Blocks a free night, or frees a blocked one. Returns true when it is now blocked.
function toggleNight(int $roomId, string $night): bool
{
    $conn = getConnection();
    if (isNightBlocked($roomId, $night)) {
        $stmt = mysqli_prepare($conn, "DELETE FROM blocked_nights WHERE room_id = ? AND night = ?");
        $nowBlocked = false;
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO blocked_nights (room_id, night) VALUES (?, ?)");
        $nowBlocked = true;
    }
    mysqli_stmt_bind_param($stmt, "is", $roomId, $night);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $nowBlocked;
}
