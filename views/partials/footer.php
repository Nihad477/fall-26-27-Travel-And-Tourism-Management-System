<?php
/* partials/footer.php  -  The scripts and the end of every page.
   $scripts comes from the controller, e.g. ["trips.js"].
   Scripts stand at the end of <body>, so every element already exists. */
?>
    <script src="js/common.js"></script>
    <?php foreach ($scripts ?? [] as $script): ?>
        <script src="js/<?= $script ?>"></script>
    <?php endforeach; ?>
</body>
</html>
