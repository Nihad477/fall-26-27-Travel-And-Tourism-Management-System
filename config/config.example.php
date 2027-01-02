<?php
/* =====================================================================
   config.example.php  -  Settings that are safe to put on GitHub
   ---------------------------------------------------------------------
   After cloning:
     1. Copy this file and name the copy  config.php
     2. Change the values in config.php if your XAMPP is different
   config.php is in .gitignore, so your own settings never go to GitHub.
   ===================================================================== */

// ---------- Database ----------
const DB_HOST = "localhost";
const DB_USER = "root";
const DB_PASS = "";
const DB_NAME = "travestro";

// ---------- API key for api/tours.php (PUT, POST, DELETE) ----------
// Change it in YOUR config.php to any long random text. api/tours.php
// refuses this example value, because everyone can read it on GitHub.
const API_KEY = "change-this-to-a-long-random-key";

// ---------- Behaviour ----------
const SHOW_ERRORS = false;          // true only while you are testing
