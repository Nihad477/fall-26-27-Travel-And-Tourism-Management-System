<?php

const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/Tour.php";

$method = $_SERVER["REQUEST_METHOD"];
$id = (int) getValue("id");

switch ($method) {
    case "GET":
        if ($id > 0) {
            $tour = findTour($id);
            if ($tour === null) {
                sendError("Tour not found", 404);
            }
            sendJson($tour);
        }
        $guideId = 0;
        if (getValue("mine") === "1") {
            requireApiRole(["Guide"]);
            $guideId = currentUserId();
        }
        sendJson(searchTours(getValue("q"), getValue("tag"), getValue("level"), $guideId));
        break;

    case "POST":
        requireToken();
        $data = readJsonBody();
        $tour = tourFromJson($data);
        $errors = validateTour($tour, 0);
        if (!isActiveGuide((int) jsonValue($data, "guide_id"))) {
            $errors["guide_id"] = "guide_id must be an active tour guide.";
        }
        if (count($errors) > 0) {
            sendJson(["error" => "Invalid data", "errors" => $errors], 400);
        }
        $newId = addTour((int) jsonValue($data, "guide_id"), $tour);
        header("Location: api/tours.php?id=" . $newId);
        sendJson(findTour($newId), 201);
        break;

    case "PUT":
        requireToken();
        if (findTour($id) === null) {
            sendError("Tour not found", 404);
        }
        $tour = tourFromJson(readJsonBody());
        $errors = validateTour($tour, $id);
        if (count($errors) > 0) {
            sendJson(["error" => "Invalid data", "errors" => $errors], 400);
        }
        updateTour($id, $tour);
        sendJson(findTour($id));
        break;

    case "DELETE":
        requireToken();
        if (findTour($id) === null) {
            sendError("Tour not found", 404);
        }
        if (countTourBookings($id) > 0) {
            sendError("This tour has bookings, so it cannot be deleted", 409);
        }
        deleteTour($id);
        http_response_code(204);           
        exit;

    default:
        header("Allow: GET, POST, PUT, DELETE");
        sendError("Method not allowed", 405);
}

function tourFromJson(array $data): array
{
    return [
        "name"    => jsonValue($data, "name"),
        "city"    => jsonValue($data, "city"),
        "tag"     => jsonValue($data, "tag"),
        "days"    => jsonValue($data, "days"),
        "seats"   => jsonValue($data, "seats"),
        "price"   => jsonValue($data, "price"),
        "level"   => jsonValue($data, "level"),
        "summary" => jsonValue($data, "summary"),
    ];
}
