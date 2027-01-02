<?php
/* =====================================================================
   startup.php  -  Runs first, for every page and every API file
   ---------------------------------------------------------------------
   index.php and every file in api/ start with:
       require_once __DIR__ . "/config/startup.php";
   ===================================================================== */

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/../helpers/validation.php";
require_once __DIR__ . "/../helpers/session.php";
require_once __DIR__ . "/../helpers/navigation.php";
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/ActivityLog.php";

// XAMPP uses a European time zone by default
date_default_timezone_set("Asia/Dhaka");

// ---------- Errors: details go to logs/error.log, visitors see a short page ----------
error_reporting(E_ALL);
ini_set("display_errors", SHOW_ERRORS ? "1" : "0");

// Writes one line at the end of logs/error.log (file handling: fopen, fwrite, fclose)
function writeErrorLog(string $text): void
{
    $file = fopen(__DIR__ . "/../logs/error.log", "a");   // "a" = add to the end
    if ($file !== false) {
        fwrite($file, date("Y-m-d H:i:s") . " | " . $text . "\n");
        fclose($file);
    }
}

// PHP calls this when an exception was not caught anywhere else
function handleError(Throwable $error): void
{
    writeErrorLog($error->getMessage() . " | " . $error->getFile() . " line " . $error->getLine());
    http_response_code(500);

    // An API file must answer with JSON, a page with HTML
    if (defined("IS_API")) {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Something went wrong on the server"]);
        exit;
    }

    $details = SHOW_ERRORS ? $error->getMessage() : "";
    require __DIR__ . "/../views/errors/500.php";
    exit;
}
set_exception_handler("handleError");

// ---------- Security headers (sent before any HTML) ----------
header("X-Frame-Options: DENY");             // no other site may show our pages in a frame (clickjacking)
header("X-Content-Type-Options: nosniff");   // the browser must trust our Content-Type, not guess it

// ---------- Session: must start before any HTML is sent ----------
startSession();
checkIdleTimeout();
