<?php
/* =====================================================================
   ProviderController.php  -  The four Service Provider pages
   ---------------------------------------------------------------------
   Owner: Member 4.
   index.php?page=rooms            the table + an empty "Add" form
   index.php?page=rooms&edit=3     the same page with room 3 in the form
   index.php?page=requests         accept or decline room requests
   index.php?page=calendar         7 nights per room; a click blocks or frees a night
   index.php?page=seats&bus=2      sell and cancel bus seats
   The rooms table and its live search come from js/rooms.js + api/rooms.php.
   ===================================================================== */

require_once __DIR__ . "/../models/Room.php";
require_once __DIR__ . "/../models/Booking.php";
require_once __DIR__ . "/../models/Bus.php";

// index.php?page=rooms
function myRooms(): void
{
    requireRole("Provider");
    $me = currentUserId();                     // the owner, always from the session

    $editId = (int) getValue("edit");          // 0 = the form adds a new room
    $room = emptyRoom();
    $errors = [];

    if ($editId > 0) {
        $room = findRoom($editId, $me);
        if ($room === null) {
            showErrorPage(404, "Room not found", "You have no room with the id " . $editId . ".");
        }
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // The Delete button of the table sends only an id
        if (isset($_POST["delete_id"])) {
            removeRoom((int) postValue("delete_id"), $me);
        }

        // Otherwise the Add / Edit form was sent
        $room = readRoomForm();
        $errors = validateRoom($room, $editId, $me);
        if (count($errors) === 0) {
            saveRoom($editId, $me, $room);
        }
    }

    $roomCount = countMyRooms($me);
    $title = "My Rooms";
    $role = "Provider";
    $scripts = ["rooms.js"];
    require __DIR__ . "/../views/provider/rooms.php";
}

function emptyRoom(): array
{
    return ["title" => "", "room_type" => "", "price" => "", "max_guests" => "", "facilities" => "", "status" => "Open"];
}

function readRoomForm(): array
{
    return [
        "title"      => postValue("title"),
        "room_type"  => postValue("room_type"),
        "price"      => postValue("price"),
        "max_guests" => postValue("max_guests"),
        "facilities" => postCheckboxes("facilities", FACILITIES),
        "status"     => postValue("status"),
    ];
}

function saveRoom(int $editId, int $providerId, array $room): void
{
    if ($editId === 0) {
        $newId = addRoom($providerId, $room);
        addLog("Added the room " . $room["title"] . " (id " . $newId . ")");
        setMessage($room["title"] . " is listed.");
    } else {
        updateRoom($editId, $providerId, $room);
        addLog("Edited the room " . $room["title"] . " (id " . $editId . ")");
        setMessage("Changes to " . $room["title"] . " saved.");
    }
    redirect("rooms");                         // Post/Redirect/Get
}

function removeRoom(int $roomId, int $providerId): void
{
    $room = findRoom($roomId, $providerId);
    if ($room === null) {
        setMessage("This room does not exist any more.", "bad");
    } elseif (countWaitingRequests($roomId) > 0) {
        setMessage($room["title"] . " has waiting booking requests. Answer them first.", "bad");
    } else {
        deleteRoom($roomId, $providerId);
        addLog("Deleted the room " . $room["title"] . " (id " . $roomId . ")");
        setMessage($room["title"] . " was deleted.", "info");
    }
    redirect("rooms");
}

// index.php?page=requests   (filters: &q=...&status=Waiting)
function bookingRequests(): void
{
    requireRole("Provider");
    $me = currentUserId();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $request = findProviderRequest((int) postValue("request_id"), $me);
        $answer = postValue("answer");

        if ($request === null) {
            setMessage("This request does not exist.", "bad");
        } elseif ($answer === "accept") {
            $problem = whyCannotAccept($request);
            if ($problem !== "") {
                setMessage($problem, "bad");
            } else {
                setRequestStatus($request["request_id"], "Accepted");
                addLog("Accepted the request of " . $request["guest"] . " for " . $request["title"]);
                setMessage("Accepted " . $request["guest"] . ". " . $request["nights"] . " night(s) are now booked in the calendar.");
            }
        } elseif ($answer === "decline" && $request["status"] === "Waiting") {
            setRequestStatus($request["request_id"], "Declined");
            addLog("Declined the request of " . $request["guest"] . " for " . $request["title"]);
            setMessage("Declined " . $request["guest"] . ".", "info");
        }
        redirect("requests");
    }

    $keyword = getValue("q");
    $status = getValue("status");
    if (!in_array($status, REQUEST_STATUSES, true)) {
        $status = "";
    }

    $requests = providerRequests($me, $keyword, $status);
    $counts = requestCounts($me);
    $title = "Booking Requests";
    $role = "Provider";
    $scripts = [];
    require __DIR__ . "/../views/provider/requests.php";
}

// index.php?page=calendar&start=2027-01-05   (7 nights from start, default today)
// Clicking a night is handled by js/calendar.js + api/nights.php (JSON).
function roomCalendar(): void
{
    requireRole("Provider");
    $me = currentUserId();

    $start = getValue("start");
    if (!isValidDate($start)) {
        $start = date("Y-m-d");
    }
    $days = [];
    for ($i = 0; $i < 7; $i++) {
        $days[] = date("Y-m-d", strtotime($start . " +" . $i . " days"));
    }

    $rooms = searchRooms($me, "", "", "");
    $taken = takenNights($me, $days[0], $days[6]);
    $previous = date("Y-m-d", strtotime($start . " -7 days"));
    $next = date("Y-m-d", strtotime($start . " +7 days"));

    $title = "Room Calendar";
    $role = "Provider";
    $scripts = ["calendar.js"];
    require __DIR__ . "/../views/provider/calendar.php";
}

// index.php?page=seats&bus=2
// Choosing a bus is a GET form. Selling and cancelling are POST forms.
function busSeatMap(): void
{
    requireRole("Provider");
    $me = currentUserId();
    $buses = providerBuses($me);

    // The chosen bus: ?bus=ID, otherwise the first one. Only this provider's buses count.
    $bus = null;
    $busId = (int) getValue("bus");
    foreach ($buses as $item) {
        if ($item["bus_id"] === $busId || ($busId === 0 && $bus === null)) {
            $bus = $item;
        }
    }
    if ($busId > 0 && $bus === null) {
        showErrorPage(404, "Bus not found", "You have no bus with the id " . $busId . ".");
    }

    $sold = $bus !== null ? soldSeats($bus["bus_id"]) : [];
    $ticket = ["seats" => [], "passenger" => "", "phone" => ""];
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST" && $bus !== null) {
        $back = "seats&bus=" . $bus["bus_id"];

        if (isset($_POST["cancel_seat"])) {
            $seat = (int) postValue("cancel_seat");
            if (isset($sold[$seat])) {
                cancelSeat($bus["bus_id"], $seat);
                addLog("Cancelled seat " . $seat . " of " . $bus["name"] . " (" . $bus["travel_date"] . ")");
                setMessage("Seat " . $seat . " is free again.", "info");
            }
            redirect($back);
        }

        $ticket = [
            "seats"     => readSeatList(postValue("seats")),
            "passenger" => postValue("passenger"),
            "phone"     => postValue("phone"),
        ];
        $errors = validateTickets($ticket, $bus, $sold);
        if (count($errors) === 0) {
            sellSeats($bus["bus_id"], $ticket);
            addLog("Sold seat(s) " . implode(", ", $ticket["seats"]) . " of " . $bus["name"] . " to " . $ticket["passenger"]);
            setMessage($ticket["passenger"] . " got seat(s) " . implode(", ", $ticket["seats"]) . ".");
            redirect($back);                   // Post/Redirect/Get
        }
    }

    $title = "Bus Seat Map";
    $role = "Provider";
    $scripts = ["seats.js"];
    require __DIR__ . "/../views/provider/seats.php";
}
