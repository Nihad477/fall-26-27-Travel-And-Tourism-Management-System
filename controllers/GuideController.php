<?php
/* =====================================================================
   GuideController.php  -  The four Tour Guide pages
   ---------------------------------------------------------------------
   Owner: Member 3.
   A controller reads the request, asks the models for data and picks
   a view. It has no SQL and no HTML.
   Day 1: each function only shows its view. When sign in works (Day 2),
   the first line of each function becomes  requireRole("Guide");
   ===================================================================== */

// index.php?page=tours
function myTours(): void
{
    $title = "My Tours";
    $role = "Guide";
    $scripts = [];
    require __DIR__ . "/../views/guide/tours.php";
}

// index.php?page=itinerary
function itineraryBuilder(): void
{
    $title = "Itinerary Builder";
    $role = "Guide";
    $scripts = [];
    require __DIR__ . "/../views/guide/itinerary.php";
}

// index.php?page=reviews
function reviewInbox(): void
{
    $title = "Review Inbox";
    $role = "Guide";
    $scripts = [];
    require __DIR__ . "/../views/guide/reviews.php";
}

// index.php?page=earnings
function myEarnings(): void
{
    $title = "Earnings";
    $role = "Guide";
    $scripts = [];
    require __DIR__ . "/../views/guide/earnings.php";
}
