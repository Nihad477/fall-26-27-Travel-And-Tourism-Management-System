<?php
/* =====================================================================
   session.php  -  Login state, page guards, CSRF token, messages, cookie
   ---------------------------------------------------------------------
   What TRAVESTRO keeps in $_SESSION:
     user_id, username, full_name, role   who is signed in
     csrf                                 the secret token of every form
     msg, msg_type                        one message for the next page
   ===================================================================== */

function startSession(): void
{
    session_name("TRAVESTRO");
    session_set_cookie_params([
        "lifetime" => 0,            // until the browser is closed
        "path"     => "/",
        "httponly" => true,         // JavaScript cannot read the cookie (XSS)
        "samesite" => "Lax",        // not sent with a POST from another site (CSRF)
    ]);
    session_start();
}

// Signs the user out after 30 minutes without any page or API request
const IDLE_LIMIT = 30 * 60;

function checkIdleTimeout(): void
{
    if (!isLoggedIn()) {
        return;
    }
    $lastSeen = $_SESSION["last_seen"] ?? time();
    if (time() - $lastSeen > IDLE_LIMIT) {
        logoutUser();
        setMessage("You were signed out after 30 minutes without activity. Please sign in again.", "info");
        return;
    }
    $_SESSION["last_seen"] = time();
}

/* ---------- Who is signed in? ---------- */

function isLoggedIn(): bool
{
    return isset($_SESSION["user_id"]);
}

function currentUserId(): int
{
    return $_SESSION["user_id"] ?? 0;
}

function loginUser(array $user): void
{
    session_regenerate_id(true);           // a new session id stops session fixation
    $_SESSION["user_id"]   = $user["user_id"];
    $_SESSION["username"]  = $user["username"];
    $_SESSION["full_name"] = $user["full_name"];
    $_SESSION["role"]      = $user["role"];
    $_SESSION["csrf"]      = bin2hex(random_bytes(32));
    $_SESSION["last_seen"] = time();
}

function logoutUser(): void
{
    session_unset();
    session_destroy();
    startSession();                        // an empty session for the next message
    session_regenerate_id(true);
}

// The signed-in user from the database, or null.
// A user who was suspended a minute ago is signed out here.
function currentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }
    $user = findUser(currentUserId());
    if ($user === null || $user["status"] !== "Active") {
        logoutUser();
        return null;
    }
    return $user;
}

/* ---------- Guards: the first line of a protected controller function ---------- */

function requireLogin(): void
{
    if (currentUser() === null) {
        // Keep a message that is already waiting (e.g. the idle sign out)
        if (!isset($_SESSION["msg"])) {
            setMessage("Please sign in first.", "info");
        }
        redirect("signin");
    }
}

function requireRole(string $role): void
{
    requireLogin();
    if ($_SESSION["role"] !== $role) {
        showErrorPage(403, "This page is not for your account",
            "You are signed in as " . $_SESSION["role"] . ". This page is only for " . $role . " accounts.");
    }
}

/* ---------- CSRF token: proves that a form came from our own page ---------- */

function csrfToken(): string
{
    if (!isset($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function isValidCsrf($token): bool
{
    return is_string($token) && hash_equals(csrfToken(), $token);
}

/* ---------- One-time message, shown on the next page (Post/Redirect/Get) ---------- */

// $type is "good", "bad" or "info" (the .notice classes in style.css)
function setMessage(string $text, string $type = "good"): void
{
    $_SESSION["msg"] = $text;
    $_SESSION["msg_type"] = $type;
}

/* ---------- Cookie: remember the username for 30 days ---------- */

function rememberUsername(string $username): void
{
    setcookie("remember_username", $username, [
        "expires"  => time() + 86400 * 30,
        "path"     => "/",
        "httponly" => true,
        "samesite" => "Lax",
    ]);
}

function forgetUsername(): void
{
    setcookie("remember_username", "", ["expires" => time() - 3600, "path" => "/"]);
}

function rememberedUsername(): string
{
    $username = $_COOKIE["remember_username"] ?? "";
    return is_string($username) ? $username : "";
}
