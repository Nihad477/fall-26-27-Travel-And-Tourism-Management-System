<?php
/* =====================================================================
   Ticket.php  -  The tickets table (Support Tickets, admin)
   ===================================================================== */

const TICKET_STATUSES = ["Open", "In Progress", "Resolved"];
const PRIORITIES = ["High", "Medium", "Low"];

// Search tickets by subject, message or the sender's name
function searchTickets(string $keyword, string $status, string $priority): array
{
    $conn = getConnection();
    $pattern = likePattern($keyword);

    $stmt = mysqli_prepare($conn,
        "SELECT tickets.ticket_id, tickets.subject, tickets.message, tickets.priority, tickets.status,
                DATE(tickets.created_at) AS created, users.full_name AS sender
         FROM tickets JOIN users ON users.user_id = tickets.user_id
         WHERE (tickets.subject LIKE ? OR tickets.message LIKE ? OR users.full_name LIKE ?)
           AND (? = '' OR tickets.status = ?)
           AND (? = '' OR tickets.priority = ?)
         ORDER BY FIELD(tickets.status, 'Open', 'In Progress', 'Resolved'),
                  FIELD(tickets.priority, 'High', 'Medium', 'Low'), tickets.created_at");
    mysqli_stmt_bind_param($stmt, "sssssss", $pattern, $pattern, $pattern, $status, $status, $priority, $priority);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $tickets = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $tickets[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $tickets;
}

// The four numbers at the top of the page
function ticketCounts(): array
{
    $conn = getConnection();
    $result = mysqli_query($conn,
        "SELECT COALESCE(SUM(status = 'Open'), 0) AS open,
                COALESCE(SUM(status = 'In Progress'), 0) AS progress,
                COALESCE(SUM(status = 'Resolved'), 0) AS resolved,
                COALESCE(SUM(priority = 'High' AND status <> 'Resolved'), 0) AS high_open
         FROM tickets");
    $counts = mysqli_fetch_assoc($result);
    foreach ($counts as $key => $value) {
        $counts[$key] = (int) $value;          // numbers in the JSON, not text
    }
    return $counts;
}

function findTicket(int $ticketId): ?array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT ticket_id, subject, status FROM tickets WHERE ticket_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $ticketId);
    mysqli_stmt_execute($stmt);
    $ticket = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $ticket ?: null;
}

function setTicketStatus(int $ticketId, string $status): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "UPDATE tickets SET status = ? WHERE ticket_id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $ticketId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Only a resolved ticket can be removed
function deleteResolvedTicket(int $ticketId): bool
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM tickets WHERE ticket_id = ? AND status = 'Resolved'");
    mysqli_stmt_bind_param($stmt, "i", $ticketId);
    mysqli_stmt_execute($stmt);
    $deleted = mysqli_stmt_affected_rows($stmt) > 0;
    mysqli_stmt_close($stmt);
    return $deleted;
}
