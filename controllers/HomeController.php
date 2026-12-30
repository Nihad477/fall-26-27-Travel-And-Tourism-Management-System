<?php
/* =====================================================================
   HomeController.php  -  The public home page
   ---------------------------------------------------------------------
   Owner: Member 2. Day 2 adds the live tour search.
   ===================================================================== */

// index.php or index.php?page=home
function showHome(): void
{
    $title = "Explore Bangladesh";
    $scripts = [];
    require __DIR__ . "/../views/home/home.php";
}
