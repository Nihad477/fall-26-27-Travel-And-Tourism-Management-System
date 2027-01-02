<?php
/* =====================================================================
   TravellerController.php  -  The four Traveller pages
   ---------------------------------------------------------------------
   Owner: Member 2.
   index.php?page=trips            my trips + the booking form
   index.php?page=trips&edit=4     the same page with trip 4 in the form
   index.php?page=wishlist         three lanes: Dream, Planned, Visited
   index.php?page=splitter         friends, expenses and who owes whom
   index.php?page=converter        a GET form: amount, from, to
   The trips table and its live search come from js/trips.js + api/trips.php.
   ===================================================================== */

require_once __DIR__ . "/../models/Trip.php";
require_once __DIR__ . "/../models/Wishlist.php";
require_once __DIR__ . "/../models/Splitter.php";
require_once __DIR__ . "/../models/Currency.php";

// index.php?page=trips
function myTrips(): void
{
    requireRole("Traveller");
    $me = currentUserId();                     // the owner, always from the session

    $editId = (int) getValue("edit");          // 0 = the form sends a new request
    $trip = ["tour_id" => getValue("tour"), "start_date" => "", "people" => "1", "phone" => "", "note" => ""];
    $errors = [];

    if ($editId > 0) {
        $trip = findMyTrip($editId, $me);
        if ($trip === null || $trip["status"] !== "Requested") {
            showErrorPage(404, "Trip not found", "You have no trip request with the id " . $editId . " that can still change.");
        }
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["delete_id"])) {
            $old = findMyTrip((int) postValue("delete_id"), $me);
            if ($old === null || $old["status"] !== "Requested") {
                setMessage("Only a request that is still waiting can be deleted.", "bad");
            } else {
                deleteTrip($old["trip_id"], $me);
                addLog("Deleted trip request " . $old["trip_id"]);
                setMessage("Trip request deleted.", "info");
            }
            redirect("trips");
        }

        $trip = [
            "tour_id"    => postValue("tour_id"),
            "start_date" => postValue("start_date"),
            "people"     => postValue("people"),
            "phone"      => postValue("phone"),
            "note"       => postValue("note"),
        ];
        $errors = validateTrip($trip, $editId, $me);
        if (count($errors) === 0) {
            $tour = findBookableTour((int) $trip["tour_id"]);
            if ($editId === 0) {
                $newId = addTrip($me, $trip);
                addLog("Requested the tour " . $tour["name"] . " (trip " . $newId . ")");
                setMessage("Request sent for " . $tour["name"] . ".");
            } else {
                updateTrip($editId, $me, $trip);
                addLog("Changed trip request " . $editId);
                setMessage("Trip request updated.");
            }
            redirect("trips");                 // Post/Redirect/Get
        }
    }

    $counts = tripCounts($me);
    $tours = publicTours("", "", 0);
    $title = "My Trips";
    $role = "Traveller";
    $scripts = ["trips.js"];
    require __DIR__ . "/../views/traveller/trips.php";
}

// index.php?page=wishlist
function wishlistBoard(): void
{
    requireRole("Traveller");
    $me = currentUserId();
    $wish = ["place" => "", "country" => "", "stage" => "Dream"];
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $action = postValue("action");

        if ($action === "add") {
            $wish = ["place" => postValue("place"), "country" => postValue("country"), "stage" => postValue("stage")];
            $errors = validateWish($wish, $me);
            if (count($errors) === 0) {
                addWish($me, $wish);
                setMessage($wish["place"] . " added to your board.");
                redirect("wishlist");
            }
        } else {
            $old = findMyWish((int) postValue("wish_id"), $me);
            if ($old !== null && $action === "move") {
                // One lane left (-1) or right (+1)
                $position = array_search($old["stage"], STAGES) + (int) postValue("step");
                if ($position >= 0 && $position < count(STAGES)) {
                    setWishStage($old["wish_id"], $me, STAGES[$position]);
                    if (STAGES[$position] === "Visited") {
                        setMessage("You visited " . $old["place"] . "! Great memory.");
                    }
                }
            } elseif ($old !== null && $action === "remove") {
                deleteWish($old["wish_id"], $me);
                setMessage($old["place"] . " removed.", "info");
            }
            redirect("wishlist");
        }
    }

    $wishes = myWishes($me);
    $title = "Wishlist Board";
    $role = "Traveller";
    $scripts = ["wishlist.js"];
    require __DIR__ . "/../views/traveller/wishlist.php";
}

// index.php?page=splitter
function expenseSplitter(): void
{
    requireRole("Traveller");
    $me = currentUserId();
    $friends = myFriends($me);
    $expenses = myExpenses($me);
    $friendName = "";
    $friendError = "";
    $expense = ["title" => "", "amount" => "", "paid_by" => ""];
    $expenseErrors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $action = postValue("action");

        if ($action === "add_friend") {
            $friendName = postValue("name");
            $friendError = validateFriend($friendName, $friends);
            if ($friendError === "") {
                addFriend($me, $friendName);
                setMessage($friendName . " joined the group.");
                redirect("splitter");
            }
        } elseif ($action === "remove_friend") {
            $friendId = (int) postValue("friend_id");
            $problem = whyFriendCannotGo($friendId, $friends, $expenses);
            if ($problem !== "") {
                setMessage($problem, "bad");
            } else {
                deleteFriend($friendId, $me);
                setMessage("Friend removed.", "info");
            }
            redirect("splitter");
        } elseif ($action === "add_expense") {
            $expense = ["title" => postValue("title"), "amount" => postValue("amount"), "paid_by" => postValue("paid_by")];
            $expenseErrors = validateExpense($expense, $friends);
            if (count($expenseErrors) === 0) {
                addExpense($me, $expense);
                setMessage("Expense added.");
                redirect("splitter");
            }
        } elseif ($action === "remove_expense") {
            deleteExpense((int) postValue("expense_id"), $me);
            setMessage("Expense deleted.", "info");
            redirect("splitter");
        }
    }

    $split = splitBalances($friends, $expenses);
    $title = "Expense Splitter";
    $role = "Traveller";
    $scripts = ["splitter.js"];
    require __DIR__ . "/../views/traveller/splitter.php";
}

// index.php?page=converter&amount=100&from=USD&to=BDT
// Converting only READS data, so the form uses GET (no CSRF token needed)
// and the answer can be bookmarked or shared as a link.
function currencyConverter(): void
{
    requireRole("Traveller");
    $rates = allRates();

    $form = [
        "amount" => getValue("amount"),
        "from"   => getValue("from") !== "" ? getValue("from") : "USD",
        "to"     => getValue("to") !== "" ? getValue("to") : "BDT",
    ];
    $errors = [];
    $answer = null;

    // Only when the form was sent (the address has an amount)
    if (isset($_GET["amount"])) {
        $errors = validateConversion($form, $rates);
        if (count($errors) === 0) {
            $answer = convertMoney((float) $form["amount"], $rates[$form["from"]], $rates[$form["to"]]);
        }
    }

    $title = "Currency Converter";
    $role = "Traveller";
    $scripts = ["converter.js"];
    require __DIR__ . "/../views/traveller/converter.php";
}
