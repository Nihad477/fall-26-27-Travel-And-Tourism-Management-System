<?php
/* =====================================================================
   api/accounts.php  -  Live search of the accounts, for the admin only
   ---------------------------------------------------------------------
   GET  api/accounts.php?q=karim&role=Guide&status=Active
   200  a JSON list of accounts
   401  not signed in          403  signed in, but not an admin
   405  any method except GET
   searchUsers() selects only the columns the table shows:
   the password hash never leaves the server.
   ===================================================================== */

const IS_API = true;                   // handleError() answers with JSON
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";

allowOnly("GET");
requireApiRole(["Admin"]);

sendJson(searchUsers(getValue("q"), getValue("role"), getValue("status")));
