<?php
/* errors/error.php  -  A page for 403 and 404.
   From showErrorPage(): $status, $heading, $text */
require __DIR__ . "/../partials/site_top.php";
?>
    <main class="page-wrap">
        <div class="box error-box">
            <p class="error-code"><?= $status ?></p>
            <h1><?= htmlspecialchars($heading) ?></h1>
            <p class="muted"><?= htmlspecialchars($text) ?></p>
            <?php if (isLoggedIn()): ?>
                <a href="index.php?page=<?= dashboardPage($_SESSION["role"]) ?>" class="btn btn-coral">Go to my dashboard</a>
            <?php else: ?>
                <a href="index.php" class="btn btn-coral">Go to the home page</a>
            <?php endif; ?>
        </div>
    </main>
<?php require __DIR__ . "/../partials/site_bottom.php"; ?>
