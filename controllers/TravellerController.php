<?php
/* =====================================================================
   TravellerController.php  -  The four Traveller pages
   ---------------------------------------------------------------------
   Owner: Member 2.
   A controller reads the request, asks the models for data and picks
   a view. It has no SQL and no HTML.
   Day 1: each function only shows its view. When sign in works (Day 2),
   the first line of each function becomes  requireRole("Traveller");
   ===================================================================== */

// index.php?page=trips
function myTrips(): void
{
    $title = "My Trips";
    $role = "Traveller";
    $scripts = [];
    require __DIR__ . "/../views/traveller/trips.php";
}

// index.php?page=wishlist
function wishlistBoard(): void
{
    $title = "Wishlist Board";
    $role = "Traveller";
    $scripts = [];
    require __DIR__ . "/../views/traveller/wishlist.php";
}

// index.php?page=splitter
function expenseSplitter(): void
{
    $title = "Expense Splitter";
    $role = "Traveller";
    $scripts = [];
    require __DIR__ . "/../views/traveller/splitter.php";
}

// index.php?page=converter
function currencyConverter(): void
{
    $title = "Currency Converter";
    $role = "Traveller";
    $scripts = [];
    require __DIR__ . "/../views/traveller/converter.php";
}
