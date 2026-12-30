<?php
/* partials/dash_top.php  -  Sidebar and top bar of every dashboard page.
   Needs $title and $role from the controller. The menu comes from
   getMenu($role), and the page that is open gets the class "current". */
$bodyClass = "dash";
require __DIR__ . "/header.php";
$name = $_SESSION["full_name"] ?? "Not signed in";
?>
    <aside class="sidebar">
        <a href="index.php" class="logo">TRAVE<span>STRO</span></a>

        <div class="profile">
            <span class="avatar"><?= htmlspecialchars(initials($name)) ?></span>
            <div><strong><?= htmlspecialchars($name) ?></strong><small><?= roleName($role) ?></small></div>
        </div>

        <?php foreach (getMenu($role) as $page => $text): ?>
            <a href="index.php?page=<?= $page ?>" class="menu-link<?php if ($page === currentPage()) echo " current"; ?>"><?= $text ?></a>
        <?php endforeach; ?>

        <!-- Signing out changes the session, so it is a POST form with the CSRF token -->
        <form action="index.php?page=signout" method="post">
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <button type="submit" class="signout">&larr; Sign out</button>
        </form>
    </aside>

    <div class="workspace">
        <header class="topbar">
            <h1><?= htmlspecialchars($title) ?></h1>
            <span class="muted"><?= date("l, j F Y") ?></span>
        </header>

        <main>
<?php require __DIR__ . "/message.php"; ?>
