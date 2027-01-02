<?php
/* =====================================================================
   navigation.php  -  Sidebar menus, redirects and error pages
   ===================================================================== */

// The sidebar menu of each role: page name => text
function getMenu(string $role): array
{
    switch ($role) {
        case "Admin":
            return [
                "accounts"  => "Accounts",
                "approvals" => "Approval Desk",
                "tickets"   => "Support Tickets",
                "promos"    => "Promo Codes",
                "log"       => "Activity Log",
            ];
        case "Traveller":
            return [
                "trips"     => "My Trips",
                "wishlist"  => "Wishlist Board",
                "splitter"  => "Expense Splitter",
                "converter" => "Currency Converter",
            ];
        case "Guide":
            return [
                "tours"     => "My Tours",
                "itinerary" => "Itinerary Builder",
                "reviews"   => "Review Inbox",
                "earnings"  => "Earnings",
            ];
        case "Provider":
            return [
                "rooms"     => "My Rooms",
                "requests"  => "Booking Requests",
                "calendar"  => "Room Calendar",
                "seats"     => "Bus Seat Map",
            ];
        default:
            return [];
    }
}

// The name of a role as people read it
function roleName(string $role): string
{
    switch ($role) {
        case "Admin":    return "Administrator";
        case "Guide":    return "Tour Guide";
        case "Provider": return "Service Provider";
        default:         return $role;
    }
}

// The first page of a role, e.g. "trips" for a Traveller
function dashboardPage(string $role): string
{
    $menu = getMenu($role);
    return array_key_first($menu) ?? "home";
}

// "MOHAMMAD AQIL SHAFIYEE" -> "MA" for the round avatar
function initials(string $name): string
{
    $words = explode(" ", $name);
    $letters = strtoupper(substr($words[0], 0, 1));
    if (count($words) > 1) {
        $letters = $letters . strtoupper(substr($words[1], 0, 1));
    }
    return $letters;
}

function redirect(string $page): void
{
    header("Location: index.php?page=" . $page);
    exit;
}

function showErrorPage(int $status, string $heading, string $text): void
{
    http_response_code($status);
    $title = $heading;
    require __DIR__ . "/../views/errors/error.php";
    exit;
}

function currentPage(): string
{
    $page = $_GET["page"] ?? "home";
    return is_string($page) ? $page : "home";
}
