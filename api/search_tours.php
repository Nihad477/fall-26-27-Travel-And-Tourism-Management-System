<?php
/* =====================================================================
   api/search_tours.php  -  Live tour search for the home page
   ---------------------------------------------------------------------
   Owner: Member 2.
   GET  api/search_tours.php?q=sea&tag=Beach&budget=10000
   200  a JSON list of tours (only tours of Active guides)
   405  any method except GET
   Public: visitors search before they have an account.
   ===================================================================== */

const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/Trip.php";

allowOnly("GET");

$tag = getValue("tag");
if (!in_array($tag, ["", "Nature", "Beach", "Adventure", "Heritage"], true)) {
    sendError("Unknown tour type", 400);
}

sendJson(publicTours(getValue("q"), $tag, (int) getValue("budget")));
