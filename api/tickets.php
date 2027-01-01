<?php
/* =====================================================================
   api/tickets.php  -  Support tickets for the admin (JSON)
   ---------------------------------------------------------------------
   GET   api/tickets.php?q=refund&status=Open&priority=High
         200  {"tickets": [...], "counts": {"open": 2, ...}}
   POST  api/tickets.php   JSON body {"ticket_id": 3, "status": "Resolved", "csrf": "..."}
         200  {"message": "...", "counts": {...}}
         400  wrong status    403  bad CSRF token    404  no such ticket
   401 not signed in, 403 not an admin, 405 any other method.
   js/tickets.js sends the POST with fetch() when a status is changed.
   ===================================================================== */

const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/Ticket.php";

requireApiRole(["Admin"]);

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    sendJson([
        "tickets" => searchTickets(getValue("q"), getValue("status"), getValue("priority")),
        "counts"  => ticketCounts(),
    ]);
}

allowOnly("POST");
$data = readJsonBody();

// The token travels inside the JSON, because this is not a normal form
if (!isValidCsrf($data["csrf"] ?? "")) {
    sendError("The page has expired. Reload it and try again.", 403);
}

$status = jsonValue($data, "status");
if (!in_array($status, TICKET_STATUSES, true)) {
    sendError("Unknown status", 400);
}

$ticket = findTicket((int) jsonValue($data, "ticket_id"));
if ($ticket === null) {
    sendError("Ticket not found", 404);
}

setTicketStatus($ticket["ticket_id"], $status);
addLog("Ticket #" . $ticket["ticket_id"] . " set to " . $status);
sendJson([
    "message" => "Ticket #" . $ticket["ticket_id"] . " is now " . $status . ".",
    "counts"  => ticketCounts(),
]);
