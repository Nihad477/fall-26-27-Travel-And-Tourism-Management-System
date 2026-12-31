<?php
/* =====================================================================
   Room.php  -  The rooms table (My Rooms page of a service provider)
   ---------------------------------------------------------------------
   Owner: Member 4.
   OWNER CHECK: every query has "provider_id = ?" with the id from the
   SESSION. Changing the id in the address (edit=2) can never open or
   change another provider's room.
   ===================================================================== */

const ROOM_TYPES = ["Standard", "Deluxe", "Suite", "Cottage"];
const ROOM_STATUSES = ["Open", "Closed"];
const FACILITIES = ["AC", "WiFi", "Sea View", "Kitchen", "Garden"];

// Live search of this provider's rooms. Empty filters match everything.
function searchRooms(int $providerId, string $keyword, string $type, string $status): array
{
    $conn = getConnection();
    $pattern = likePattern($keyword);

    $stmt = mysqli_prepare($conn,
        "SELECT room_id, title, room_type, price, max_guests, facilities, status
         FROM rooms
         WHERE provider_id = ?
           AND (title LIKE ? OR facilities LIKE ?)
           AND (? = '' OR room_type = ?)
           AND (? = '' OR status = ?)
         ORDER BY room_id");
    mysqli_stmt_bind_param($stmt, "issssss", $providerId, $pattern, $pattern, $type, $type, $status, $status);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $rooms = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rooms[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $rooms;
}

// One room, but only if it belongs to this provider. null otherwise.
function findRoom(int $roomId, int $providerId): ?array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT room_id, title, room_type, price, max_guests, facilities, status
         FROM rooms WHERE room_id = ? AND provider_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $roomId, $providerId);
    mysqli_stmt_execute($stmt);
    $room = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $room ?: null;
}

function countMyRooms(int $providerId): int
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM rooms WHERE provider_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $providerId);
    mysqli_stmt_execute($stmt);
    $count = mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];
    mysqli_stmt_close($stmt);
    return $count;
}

// The PHP checks of the room form. Returns field => message.
function validateRoom(array $room, int $editId, int $providerId): array
{
    $errors = [];

    if (!isLengthBetween($room["title"], 4, 50)) {
        $errors["stayTitle"] = "Room name needs 4 to 50 characters.";
    } else {
        // The same provider cannot have two rooms with the same name
        $conn = getConnection();
        $stmt = mysqli_prepare($conn,
            "SELECT COUNT(*) FROM rooms WHERE provider_id = ? AND title = ? AND room_id <> ?");
        mysqli_stmt_bind_param($stmt, "isi", $providerId, $room["title"], $editId);
        mysqli_stmt_execute($stmt);
        if (mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0] > 0) {
            $errors["stayTitle"] = "You already have a room with this name.";
        }
        mysqli_stmt_close($stmt);
    }

    if (!in_array($room["room_type"], ROOM_TYPES, true)) {
        $errors["stayType"] = "Choose a room type.";
    }
    if (!isWholeNumber($room["price"], 500, 50000)) {
        $errors["stayPrice"] = "500 to 50,000 taka per night.";
    }
    if (!isWholeNumber($room["max_guests"], 1, 8)) {
        $errors["stayGuests"] = "1 to 8 guests.";
    }
    if ($room["facilities"] === "") {
        $errors["facilityBox"] = "Tick at least one facility.";
    }
    if (!in_array($room["status"], ROOM_STATUSES, true)) {
        $errors["stayStatus"] = "Choose open or closed.";
    }
    return $errors;
}

function addRoom(int $providerId, array $room): int
{
    $conn = getConnection();
    $price = (int) $room["price"];
    $guests = (int) $room["max_guests"];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO rooms (provider_id, title, room_type, price, max_guests, facilities, status)
         VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "issiiss", $providerId, $room["title"], $room["room_type"], $price, $guests,
        $room["facilities"], $room["status"]);
    mysqli_stmt_execute($stmt);
    $newId = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    return $newId;
}

function updateRoom(int $roomId, int $providerId, array $room): void
{
    $conn = getConnection();
    $price = (int) $room["price"];
    $guests = (int) $room["max_guests"];

    $stmt = mysqli_prepare($conn,
        "UPDATE rooms SET title = ?, room_type = ?, price = ?, max_guests = ?, facilities = ?, status = ?
         WHERE room_id = ? AND provider_id = ?");
    mysqli_stmt_bind_param($stmt, "ssiissii", $room["title"], $room["room_type"], $price, $guests,
        $room["facilities"], $room["status"], $roomId, $providerId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// A room with booking requests that are still waiting cannot be deleted
function countWaitingRequests(int $roomId): int
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) FROM room_requests WHERE room_id = ? AND status = 'Waiting'");
    mysqli_stmt_bind_param($stmt, "i", $roomId);
    mysqli_stmt_execute($stmt);
    $count = mysqli_fetch_row(mysqli_stmt_get_result($stmt))[0];
    mysqli_stmt_close($stmt);
    return $count;
}

// Its blocked nights and old requests go too (ON DELETE CASCADE)
function deleteRoom(int $roomId, int $providerId): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM rooms WHERE room_id = ? AND provider_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $roomId, $providerId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
