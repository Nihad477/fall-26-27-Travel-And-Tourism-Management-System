<?php
/* partials/header.php  -  <head> and the opening <body> of every page.
   Needs $title from the controller. $bodyClass is optional ("dash"). */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="TRAVESTRO - guided tours, stays and transport across Bangladesh">
    <title><?= htmlspecialchars($title) ?> | TRAVESTRO</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="<?= $bodyClass ?? "" ?>">
