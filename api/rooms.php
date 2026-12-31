<?php
/* =====================================================================
   api/rooms.php  -  Live search of MY rooms (service provider)
   ---------------------------------------------------------------------
   Owner: Member 4.
   GET  api/rooms.php?q=sea&type=Deluxe&status=Open
   200  a JSON list of the signed-in provider's rooms
   401  not signed in          403  signed in, but not a provider
   405  any method except GET
   The provider id comes from the session, never from the address, so
   a provider can only ever see their own rooms (owner check).
   ===================================================================== */

const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/Room.php";

allowOnly("GET");
requireApiRole(["Provider"]);

sendJson(searchRooms(currentUserId(), getValue("q"), getValue("type"), getValue("status")));
