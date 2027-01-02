<?php
/* =====================================================================
   ActivityLog.php  -  The activity_log table
   ---------------------------------------------------------------------
   Every important action adds one row, e.g. "Approved White Orchid".
   The admin reads them on the Activity Log page (index.php?page=log).
   ===================================================================== */

function addLog(string $action): void
{
    $conn = getConnection();
    $userId = isLoggedIn() ? currentUserId() : null;     // null = a visitor (sign up)

    $stmt = mysqli_prepare($conn, "INSERT INTO activity_log (user_id, action) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "is", $userId, $action);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// The log for the admin, newest first (at most 200 rows).
// $who = "" (everyone), a role, or "Visitor" (no account, e.g. sign up).
// $days = 0 for all time, otherwise only the last $days days.
function searchLog(string $keyword, string $who, int $days): array
{
    $conn = getConnection();
    $pattern = likePattern($keyword);

    $stmt = mysqli_prepare($conn,
        "SELECT activity_log.action, activity_log.created_at,
                users.full_name, users.username, users.role
         FROM activity_log
         LEFT JOIN users ON users.user_id = activity_log.user_id
         WHERE (activity_log.action LIKE ? OR users.full_name LIKE ? OR users.username LIKE ?)
           AND (? = '' OR (? = 'Visitor' AND activity_log.user_id IS NULL) OR users.role = ?)
           AND (? = 0 OR activity_log.created_at >= NOW() - INTERVAL ? DAY)
         ORDER BY activity_log.log_id DESC
         LIMIT 200");
    mysqli_stmt_bind_param($stmt, "ssssssii", $pattern, $pattern, $pattern, $who, $who, $who, $days, $days);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $rows;
}

// The three numbers at the top of the Activity Log page
function logCounts(): array
{
    $conn = getConnection();
    $result = mysqli_query($conn,
        "SELECT COALESCE(SUM(created_at >= CURDATE()), 0) AS today,
                COALESCE(SUM(created_at >= NOW() - INTERVAL 7 DAY), 0) AS week,
                COUNT(*) AS total
         FROM activity_log");
    return mysqli_fetch_assoc($result);
}
