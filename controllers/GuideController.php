<?php

require_once __DIR__ . "/../models/Tour.php";
require_once __DIR__ . "/../models/Itinerary.php";
require_once __DIR__ . "/../models/Review.php";
require_once __DIR__ . "/../models/Earning.php";

function myTours(): void
{
    requireRole("Guide");
    $me = currentUserId();

    $editId = (int) getValue("edit");          
    $tour = emptyTour();
    $errors = [];

    if ($editId > 0) {
        $tour = findGuideTour($editId, $me);
        if ($tour === null) {
            showErrorPage(404, "Tour not found", "You have no tour with the id " . $editId . ".");
        }
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["delete_id"])) {
            removeTour((int) postValue("delete_id"), $me);
        }

        $tour = readTourForm();
        $errors = validateTour($tour, $editId);
        if (count($errors) === 0) {
            if ($editId === 0) {
                $newId = addTour($me, $tour);
                addLog("Published the tour " . $tour["name"] . " (id " . $newId . ")");
                setMessage($tour["name"] . " is now live.");
            } else {
                updateTour($editId, $tour);
                addLog("Edited the tour " . $tour["name"] . " (id " . $editId . ")");
                setMessage("Changes to " . $tour["name"] . " saved.");
            }
            redirect("tours");                 
        }
    }

    $title = "My Tours";
    $role = "Guide";
    $scripts = ["tours.js"];
    require __DIR__ . "/../views/guide/tours.php";
}

function emptyTour(): array
{
    return ["name" => "", "city" => "", "tag" => "", "days" => "", "seats" => "", "price" => "", "level" => "Easy", "summary" => ""];
}

function readTourForm(): array
{
    return [
        "name"    => postValue("name"),
        "city"    => postValue("city"),
        "tag"     => postValue("tag"),
        "days"    => postValue("days"),
        "seats"   => postValue("seats"),
        "price"   => postValue("price"),
        "level"   => postValue("level"),
        "summary" => postValue("summary"),
    ];
}

function removeTour(int $tourId, int $guideId): void
{
    $tour = findGuideTour($tourId, $guideId);
    if ($tour === null) {
        setMessage("This tour does not exist any more.", "bad");
    } elseif (countTourBookings($tourId) > 0) {
        setMessage($tour["name"] . " has bookings, so it cannot be deleted.", "bad");
    } else {
        deleteTour($tourId);
        addLog("Deleted the tour " . $tour["name"] . " (id " . $tourId . ")");
        setMessage($tour["name"] . " was deleted.", "info");
    }
    redirect("tours");
}

function itineraryBuilder(): void
{
    requireRole("Guide");
    $me = currentUserId();
    $myTours = guideTours($me);

    
    $tourId = (int) getValue("tour");
    if ($tourId === 0 && count($myTours) > 0) {
        $tourId = $myTours[0]["tour_id"];
    }
    $tour = $tourId > 0 ? findGuideTour($tourId, $me) : null;
    if ($tourId > 0 && $tour === null) {
        showErrorPage(404, "Tour not found", "You have no tour with the id " . $tourId . ".");
    }

    $stops = $tour !== null ? tourStops($tour["tour_id"]) : [];
    $stop = ["day_no" => "1", "start_time" => "", "activity" => ""];
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST" && $tour !== null) {
        if (isset($_POST["remove_id"])) {
            if (deleteStop((int) postValue("remove_id"), $me)) {
                addLog("Removed a stop from the plan of " . $tour["name"]);
                setMessage("Stop removed.", "info");
            }
            redirect("itinerary&tour=" . $tour["tour_id"]);
        }

        $stop = [
            "day_no"     => postValue("day_no"),
            "start_time" => postValue("start_time"),
            "activity"   => postValue("activity"),
        ];
        $errors = validateStop($stop, $tour, $stops);
        if (count($errors) === 0) {
            addStop($tour["tour_id"], $stop);
            addLog("Added a stop to the plan of " . $tour["name"]);
            setMessage("Stop added to day " . $stop["day_no"] . ".");
            redirect("itinerary&tour=" . $tour["tour_id"]);
        }
    }

    
    $emptyDays = [];
    if ($tour !== null) {
        for ($day = 1; $day <= $tour["days"]; $day++) {
            $found = false;
            foreach ($stops as $item) {
                if ($item["day_no"] === $day) {
                    $found = true;
                }
            }
            if (!$found) {
                $emptyDays[] = $day;
            }
        }
    }

    $title = "Itinerary Builder";
    $role = "Guide";
    $scripts = ["itinerary.js"];
    require __DIR__ . "/../views/guide/itinerary.php";
}

function reviewInbox(): void
{
    requireRole("Guide");
    $me = currentUserId();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $reviewId = (int) postValue("review_id");
        $reply = postValue("reply");

        if (!isLengthBetween($reply, 5, 300)) {
            setMessage("A reply needs 5 to 300 characters.", "bad");
        } elseif (saveReply($reviewId, $me, $reply)) {
            addLog("Replied to review " . $reviewId);
            setMessage("Reply sent.");
        } else {
            setMessage("This review cannot be answered.", "bad");
        }
        redirect("reviews");
    }

    
    $show = getValue("show");
    if (!in_array($show, ["all", "todo", "done"], true)) {
        $show = "all";
    }
    $stars = (int) getValue("stars");
    if ($stars < 0 || $stars > 5) {
        $stars = 0;
    }

    $reviews = guideReviews($me, $show, $stars);
    $stats = reviewStats($me);
    $title = "Review Inbox";
    $role = "Guide";
    $scripts = ["reviews.js"];
    require __DIR__ . "/../views/guide/reviews.php";
}

function myEarnings(): void
{
    requireRole("Guide");
    $me = currentUserId();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $trip = findGuideTrip((int) postValue("trip_id"), $me);
        $newStatus = $trip !== null ? nextTripStatus($trip, postValue("action")) : "";

        if ($newStatus === "") {
            setMessage("This trip cannot change that way now.", "bad");
        } else {
            setTripStatus($trip["trip_id"], $newStatus);
            addLog("Trip " . $trip["trip_id"] . " of " . $trip["traveller"] . " set to " . $newStatus);
            setMessage($trip["tour_name"] . " for " . $trip["traveller"] . " is now " . strtolower($newStatus) . ".",
                $newStatus === "Cancelled" ? "info" : "good");
        }
        redirect("earnings");
    }

    $months = paidMonths($me);
    $month = getValue("month");
    if (!in_array($month, $months, true)) {
        $month = "";
    }
    $status = getValue("status");
    if (!in_array($status, ["Confirmed", "Completed"], true)) {
        $status = "";
    }

    $waiting = waitingTrips($me);
    $paid = paidTrips($me, $month, $status);

    $total = 0;
    $people = 0;
    foreach ($paid as $trip) {
        $total = $total + $trip["value"] * GUIDE_SHARE;
        $people = $people + $trip["people"];
    }

    $title = "Earnings";
    $role = "Guide";
    $scripts = [];
    require __DIR__ . "/../views/guide/earnings.php";
}
