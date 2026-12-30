<?php
/* =====================================================================
   AdminController.php  -  The four Admin pages
   ---------------------------------------------------------------------
   Owner: the Leader.
   A controller reads the request, asks the models for data and picks
   a view. It has no SQL and no HTML.
   Day 1: each function only shows its view. When sign in works (Day 2),
   the first line of each function becomes  requireRole("Admin");
   ===================================================================== */

// index.php?page=accounts
function manageAccounts(): void
{
    $title = "Accounts";
    $role = "Admin";
    $scripts = [];
    require __DIR__ . "/../views/admin/accounts.php";
}

// index.php?page=approvals
function approvalDesk(): void
{
    $title = "Approval Desk";
    $role = "Admin";
    $scripts = [];
    require __DIR__ . "/../views/admin/approvals.php";
}

// index.php?page=tickets
function supportTickets(): void
{
    $title = "Support Tickets";
    $role = "Admin";
    $scripts = [];
    require __DIR__ . "/../views/admin/tickets.php";
}

// index.php?page=promos
function promoCodes(): void
{
    $title = "Promo Codes";
    $role = "Admin";
    $scripts = [];
    require __DIR__ . "/../views/admin/promos.php";
}
