<?php
/* =====================================================================
   HomeController.php  -  The public home page
   ---------------------------------------------------------------------
   Owner: Member 2.
   The tour cards and their live search come from js/home.js +
   api/search_tours.php, so the page itself only needs the total.
   ===================================================================== */

require_once __DIR__ . "/../models/Trip.php";

// index.php or index.php?page=home
function showHome(): void
{
    $tourTotal = countPublicTours();
    $title = "Explore Bangladesh";
    $scripts = ["home.js"];
    require __DIR__ . "/../views/home/home.php";
}
