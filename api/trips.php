<?php
/* =====================================================================
   api/trips.php  -  Live search of MY trips (traveller)
   ---------------------------------------------------------------------
   Owner: Member 2.
   GET  api/trips.php?q=sylhet&status=Requested
   200  a JSON list of the signed-in traveller's trips
   401  not signed in          403  signed in, but not a traveller
   405  any method except GET
   The traveller id comes from the session, never from the address.
   ===================================================================== */

const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/Trip.php";

allowOnly("GET");
requireApiRole(["Traveller"]);

sendJson(myTripList(currentUserId(), getValue("q"), getValue("status")));
