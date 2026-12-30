<?php
/* =====================================================================
   SignupController.php  -  Create a new account
   ---------------------------------------------------------------------
   Owner: Member 4. Day 2 adds the PHP checks and the INSERT.
   ===================================================================== */

// index.php?page=signup
function signUp(): void
{
    $title = "Create account";
    $scripts = [];
    require __DIR__ . "/../views/auth/signup.php";
}
