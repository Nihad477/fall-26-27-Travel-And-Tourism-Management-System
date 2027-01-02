<?php
/* =====================================================================
   api.php  -  Functions shared by the files in api/
   ---------------------------------------------------------------------
   An API file prints JSON only, never HTML. The status code tells what
   happened, and an error is always {"error": "..."}.
   ===================================================================== */

function sendJson($data, int $status = 200): void
{
    http_response_code($status);
    header("Content-Type: application/json");
    echo json_encode($data);
    exit;
}

function sendError(string $message, int $status): void
{
    sendJson(["error" => $message], $status);
}

// 405 when the method is wrong, e.g. a GET to an API that only takes POST
function allowOnly(string $method): void
{
    if ($_SERVER["REQUEST_METHOD"] !== $method) {
        header("Allow: " . $method);
        sendError("Method not allowed", 405);
    }
}

// 401 = not signed in, 403 = signed in with the wrong role
function requireApiRole(array $roles): void
{
    if (currentUser() === null) {
        sendError("Please sign in", 401);
    }
    if (!in_array($_SESSION["role"], $roles, true)) {
        sendError("Not allowed for your role", 403);
    }
}

// For programs that call the REST API: Authorization: Bearer <API_KEY>
function requireToken(): void
{
    // The example key from config.example.php is public on GitHub: never accept it
    if (API_KEY === "" || API_KEY === "change-this-to-a-long-random-key") {
        sendError("The API key is not set up. Change API_KEY in config/config.php", 503);
    }
    $header = $_SERVER["HTTP_AUTHORIZATION"] ?? getallheaders()["Authorization"] ?? "";
    if (!hash_equals("Bearer " . API_KEY, $header)) {
        sendError("A valid API key is required", 401);
    }
}

// The JSON that fetch() sent in the body, as an array
function readJsonBody(): array
{
    $data = json_decode(file_get_contents("php://input"), true);
    return is_array($data) ? $data : [];
}

// One cleaned text value from that JSON
function jsonValue(array $data, string $name): string
{
    $value = $data[$name] ?? "";
    return is_scalar($value) ? test_input((string) $value) : "";
}
