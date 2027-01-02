<?php

require_once __DIR__ . "/../models/Auth.php";

function signIn(): void
{
    
    if (isLoggedIn()) {
        redirect(dashboardPage($_SESSION["role"]));
    }

    
    $login = rememberedUsername();
    $remember = $login !== "";
    $errors = [];
    $notice = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $login = postValue("login");
        $password = postPassword("password");
        $remember = postValue("remember") === "yes";

        if ($login === "") {
            $errors["loginId"] = "Please type your username or email.";
        }
        if ($password === "") {
            $errors["loginPass"] = "Please type your password.";
        }

        if (count($errors) === 0) {
            $account = findLoginAccount($login);

            
            
            if ($account === null || !password_verify($password, $account["password_hash"])) {
                $notice = "Wrong username/email or password. Please try again.";
            } elseif ($account["status"] === "Pending") {
                $notice = "Hi " . $account["full_name"] . ", your account is still waiting for admin approval.";
            } elseif ($account["status"] !== "Active") {
                $notice = "This account is " . strtolower($account["status"]) . ". Please contact the help desk.";
            } else {
                loginUser($account);

                
                if ($remember) {
                    rememberUsername($account["username"]);
                } else {
                    forgetUsername();
                }

                addLog("Signed in");
                setMessage("Welcome back, " . $account["full_name"] . "!");
                redirect(dashboardPage($account["role"]));
            }
        }
    }

    $title = "Sign in";
    $scripts = ["signin.js"];
    require __DIR__ . "/../views/auth/signin.php";
}

function signOut(): void
{
    
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        redirect("home");
    }
    if (isLoggedIn()) {
        addLog("Signed out");
    }
    logoutUser();
    setMessage("You are signed out. See you soon!", "info");
    redirect("signin");
}
