<?php
/* =====================================================================
   ProviderController.php  -  The four Service Provider pages
   ---------------------------------------------------------------------
   Owner: Member 4.
   A controller reads the request, asks the models for data and picks
   a view. It has no SQL and no HTML.
   Day 1: each function only shows its view. When sign in works (Day 2),
   the first line of each function becomes  requireRole("Provider");
   ===================================================================== */

// index.php?page=rooms
function myRooms(): void
{
    $title = "My Rooms";
    $role = "Provider";
    $scripts = [];
    require __DIR__ . "/../views/provider/rooms.php";
}

// index.php?page=requests
function bookingRequests(): void
{
    $title = "Booking Requests";
    $role = "Provider";
    $scripts = [];
    require __DIR__ . "/../views/provider/requests.php";
}

// index.php?page=calendar
function roomCalendar(): void
{
    $title = "Room Calendar";
    $role = "Provider";
    $scripts = [];
    require __DIR__ . "/../views/provider/calendar.php";
}

// index.php?page=seats
function busSeatMap(): void
{
    $title = "Bus Seat Map";
    $role = "Provider";
    $scripts = [];
    require __DIR__ . "/../views/provider/seats.php";
}
