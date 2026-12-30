<?php
/* partials/site_top.php  -  The top bar of the public pages (home, errors) */
require __DIR__ . "/header.php";
?>
    <header class="site-top">
        <a href="index.php" class="logo">TRAVE<span>STRO</span></a>
        <nav class="site-links">
            <a href="index.php#tours">Tours</a>
            <a href="index.php#how">How it works</a>
            <a href="index.php#join">Join us</a>
            <?php if (isLoggedIn()): ?>
                <a href="index.php?page=<?= dashboardPage($_SESSION["role"]) ?>" class="btn btn-coral btn-mini">My dashboard</a>
            <?php else: ?>
                <a href="index.php?page=signin">Sign in</a>
                <a href="index.php?page=signup" class="btn btn-coral btn-mini">Create account</a>
            <?php endif; ?>
        </nav>
    </header>
