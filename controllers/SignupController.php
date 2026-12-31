<?php
/* =====================================================================
   SignupController.php  -  Create a new account
   ---------------------------------------------------------------------
   Owner: Member 4.
   index.php?page=signup   GET shows the form, POST saves the account.
   A traveller can sign in at once. A guide or provider waits for the
   admin on the Approval Desk.
   ===================================================================== */

require_once __DIR__ . "/../models/Signup.php";

// index.php?page=signup
function signUp(): void
{
    // Someone who is signed in does not need a new account
    if (isLoggedIn()) {
        redirect(dashboardPage($_SESSION["role"]));
    }

    $form = emptySignup();
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $form = readSignupForm();
        $errors = validateSignup($form);

        if (count($errors) === 0) {
            $userId = createAccount($form);
            addLog("New " . strtolower(roleName($form["role"])) . " account " . $form["username"] . " signed up (id " . $userId . ")");

            if ($form["role"] === "Traveller") {
                setMessage("Welcome, " . $form["full_name"] . "! Your traveller account is ready. Please sign in.");
            } else {
                setMessage("Thanks, " . $form["full_name"] . "! Your account was sent to the admin team for approval.", "info");
            }
            redirect("signin");                  // Post/Redirect/Get
        }
    }

    $title = "Create account";
    $scripts = ["signup.js"];
    require __DIR__ . "/../views/auth/signup.php";
}

function emptySignup(): array
{
    return [
        "role" => "", "full_name" => "", "username" => "", "email" => "", "phone" => "", "birth_date" => "",
        "password" => "", "confirm" => "", "home_city" => "", "trip_types" => "", "licence_no" => "",
        "years_exp" => "", "region" => "", "languages" => "", "business_name" => "", "trade_no" => "",
        "offer_type" => "", "address" => "", "agree" => "",
    ];
}

function readSignupForm(): array
{
    return [
        "role"          => postValue("role"),
        "full_name"     => postValue("full_name"),
        "username"      => postValue("username"),
        "email"         => strtolower(postValue("email")),
        "phone"         => postValue("phone"),
        "birth_date"    => postValue("birth_date"),
        "password"      => postPassword("password"),
        "confirm"       => postPassword("confirm"),
        "home_city"     => postValue("home_city"),
        "trip_types"    => postCheckboxes("trip_types", TRIP_TYPES),
        "licence_no"    => strtoupper(postValue("licence_no")),
        "years_exp"     => postValue("years_exp"),
        "region"        => postValue("region"),
        "languages"     => postCheckboxes("languages", LANGUAGES),
        "business_name" => postValue("business_name"),
        "trade_no"      => strtoupper(postValue("trade_no")),
        "offer_type"    => postValue("offer_type"),
        "address"       => postValue("address"),
        "agree"         => postValue("agree"),
    ];
}
