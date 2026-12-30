<?php
/* =====================================================================
   db.php  -  One MySQL connection for the whole page
   ---------------------------------------------------------------------
   MySQLi PROCEDURAL style: every function starts with mysqli_ and
   takes the connection (or the statement) as its first argument.
   ===================================================================== */

function getConnection(): mysqli
{
    // static keeps $conn alive between calls: we connect once per page
    static $conn = null;

    if ($conn === null) {
        // A database error becomes an exception, handleError() catches it
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        mysqli_set_charset($conn, "utf8mb4");
        mysqli_query($conn, "SET time_zone = '+06:00'");   // Dhaka time for NOW()
    }
    return $conn;
}
