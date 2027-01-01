<?php
/* =====================================================================
   api/promos.php  -  Test a promo code on an amount
   ---------------------------------------------------------------------
   GET  api/promos.php?code=WINTER25&amount=10000
   200  {"valid": true, "percent": 25, "saving": 2500, "total": 7500}
        {"valid": false, "message": "This code is expired."}
   400  the amount is not a number above 0
   401 not signed in, 403 not an admin or traveller, 405 not GET.
   ===================================================================== */

const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/Promo.php";

allowOnly("GET");
requireApiRole(["Admin", "Traveller"]);

$code = strtoupper(getValue("code"));
$amount = getValue("amount");
if (!isWholeNumber($amount, 1, 10000000)) {
    sendError("Type an amount above 0", 400);
}

$promo = findPromoByCode($code);
if ($promo === null) {
    sendJson(["valid" => false, "message" => "No such code."]);
}
if ($promo["state"] !== "Active") {
    sendJson(["valid" => false, "message" => "This code is " . strtolower($promo["state"]) . "."]);
}

$saving = round((int) $amount * $promo["percent"] / 100);
sendJson(["valid" => true, "percent" => $promo["percent"], "saving" => $saving, "total" => (int) $amount - $saving]);
