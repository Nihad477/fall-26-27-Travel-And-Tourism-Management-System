<?php
/* =====================================================================
   ActivityLog.php  -  The activity_log table
   ---------------------------------------------------------------------
   Every important action adds one row, e.g. "Approved White Orchid".
   The admin reads them on the Activity Log page (Day 5).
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
