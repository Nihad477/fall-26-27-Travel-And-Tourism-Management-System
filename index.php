<?php
/* =====================================================================
   index.php  -  The single entry point of TRAVESTRO (the router)
   ---------------------------------------------------------------------
   Every page is opened as   index.php?page=NAME
   This file checks the CSRF token of every form and calls ONE
   controller function. It has no HTML and no SQL.

   One request:  browser -> index.php -> controller -> model (MySQL) -> view -> browser
   ===================================================================== */

require_once __DIR__ . "/config/startup.php";
require_once __DIR__ . "/controllers/HomeController.php";
require_once __DIR__ . "/controllers/AuthController.php";
require_once __DIR__ . "/controllers/SignupController.php";
require_once __DIR__ . "/controllers/AdminController.php";
require_once __DIR__ . "/controllers/TravellerController.php";
require_once __DIR__ . "/controllers/GuideController.php";
require_once __DIR__ . "/controllers/ProviderController.php";

// Every POST form must carry the secret token from the session (CSRF)
if ($_SERVER["REQUEST_METHOD"] === "POST" && !isValidCsrf($_POST["csrf"] ?? "")) {
    showErrorPage(403, "This form has expired",
        "The page was open for too long, or the form did not come from this site. Go back, reload the page and try again.");
}

switch (currentPage()) {
    // Public pages
    case "home":      showHome();        break;
    case "signin":    signIn();          break;
    case "signout":   signOut();         break;
    case "signup":    signUp();          break;

    // Admin
    case "accounts":  manageAccounts();  break;
    case "approvals": approvalDesk();    break;
    case "tickets":   supportTickets();  break;
    case "promos":    promoCodes();      break;
    case "log":       activityLog();     break;

    // Traveller
    case "trips":     myTrips();         break;
    case "wishlist":  wishlistBoard();   break;
    case "splitter":  expenseSplitter(); break;
    case "converter": currencyConverter(); break;

    // Tour Guide
    case "tours":     myTours();         break;
    case "itinerary": itineraryBuilder(); break;
    case "reviews":   reviewInbox();     break;
    case "earnings":  myEarnings();      break;

    // Service Provider
    case "rooms":     myRooms();         break;
    case "requests":  bookingRequests(); break;
    case "calendar":  roomCalendar();    break;
    case "seats":     busSeatMap();      break;

    default:
        showErrorPage(404, "Page not found", "There is no page at this address. Check the link or start from the home page.");
}
