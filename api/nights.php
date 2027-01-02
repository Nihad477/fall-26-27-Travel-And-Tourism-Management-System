<?php
/* =====================================================================
   api/nights.php  -  Block or free one night in the Room Calendar
   ---------------------------------------------------------------------
   Owner: Member 4.
   POST api/nights.php   JSON body {"room_id": 2, "night": "2027-01-05", "csrf": "..."}
   200  {"blocked": true,  "message": "..."}   the night is blocked now
        {"blocked": false, "message": "..."}   the night is free again
   400  wrong date or a night in the past
   403  bad CSRF token        404  not one of your rooms
   409  the room is closed, or a guest booked that night
   401 not signed in, 403 not a provider, 405 any method except POST.
   js/calendar.js sends it with fetch() when a night is clicked.
   ===================================================================== */

const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/Room.php";
require_once __DIR__ . "/../models/Booking.php";

allowOnly("POST");
requireApiRole(["Provider"]);

$data = readJsonBody();
if (!isValidCsrf($data["csrf"] ?? "")) {
    sendError("The page has expired. Reload it and try again.", 403);
}

$night = jsonValue($data, "night");
if (!isValidDate($night)) {
    sendError("Wrong date", 400);
}
if ($night < date("Y-m-d")) {
    sendError("A night in the past cannot change", 400);
}

// Owner check: the room must belong to the signed-in provider
$room = findRoom((int) jsonValue($data, "room_id"), currentUserId());
if ($room === null) {
    sendError("Room not found", 404);
}
if ($room["status"] === "Closed") {
    sendError($room["title"] . " is closed", 409);
}

$taken = takenNights(currentUserId(), $night, $night);
if (($taken[$room["room_id"] . "|" . $night] ?? "") === "Booked") {
    sendError("A guest booked " . $room["title"] . " on " . $night, 409);
}

$blocked = toggleNight($room["room_id"], $night);
addLog(($blocked ? "Blocked " : "Freed ") . $room["title"] . " on " . $night);
sendJson([
    "blocked" => $blocked,
    "message" => $room["title"] . " on " . $night . ($blocked ? " is blocked." : " is free again."),
]);
