<?php
/* errors/500.php  -  Something failed on the server. From handleError(): $details
   It uses no partials, because the part that failed may be one of them. */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Something went wrong | TRAVESTRO</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="page-wrap">
        <div class="box error-box">
            <p class="error-code">500</p>
            <h1>Something went wrong</h1>
            <p class="muted">TRAVESTRO cannot answer right now. Please try again in a few minutes.</p>
            <p class="muted">Setting up the project? Check that MySQL is running in XAMPP and that
                database/travestro.sql was imported. The exact reason is in logs/error.log.</p>
            <?php if ($details !== ""): ?>
                <div class="notice bad"><?= htmlspecialchars($details) ?></div>
            <?php endif; ?>
            <a href="index.php" class="btn btn-coral">Try again</a>
        </div>
    </main>
</body>
</html>
