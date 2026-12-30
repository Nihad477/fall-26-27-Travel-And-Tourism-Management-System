<?php
/* =====================================================================
   AuthController.php  -  Sign in and sign out
   ---------------------------------------------------------------------
   Owner: Member 3. Day 2 adds the real sign in (password_verify,
   session, remember-me cookie) and the real sign out.
   ===================================================================== */

// index.php?page=signin
function signIn(): void
{
    $title = "Sign in";
    $scripts = [];
    require __DIR__ . "/../views/auth/signin.php";
}

// index.php?page=signout  (Day 2: logoutUser(), then a message)
function signOut(): void
{
    redirect("signin");
}
