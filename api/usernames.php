<?php
/* =====================================================================
   api/usernames.php  -  Is this username free? (sign up page)
   ---------------------------------------------------------------------
   Owner: Member 4.
   GET  api/usernames.php?username=karim_01
   200  {"available": true,  "message": "This username is free."}
        {"available": false, "message": "This username is taken. ..."}
   405  any method except GET
   js/signup.js calls it with XMLHttpRequest while the user types.
   No sign in needed: the visitor does not have an account yet.
   ===================================================================== */

const IS_API = true;                   // handleError() answers with JSON
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/Signup.php";

allowOnly("GET");

$username = getValue("username");

if (!isValidUsername($username)) {
    sendJson(["available" => false, "message" => "4 to 15 letters, numbers or _ (no spaces)."]);
}
if (!isUsernameFree($username)) {
    sendJson(["available" => false, "message" => "This username is taken. Try another one."]);
}
sendJson(["available" => true, "message" => "This username is free."]);
