<?php
/* views/traveller/wishlist.php  -  Wishlist Board (Member 2)
   From wishlistBoard(): $wishes, $wish (the add form), $errors
   Every button is a small POST form with an "action": add, move or remove. */
require __DIR__ . "/../partials/dash_top.php";

// The small POST form behind one button of a card
function wishButton(int $wishId, string $action, int $step, string $text, string $class): void
{
    ?>
    <form method="post" action="index.php?page=wishlist" style="display:inline">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <input type="hidden" name="action" value="<?= $action ?>">
        <input type="hidden" name="wish_id" value="<?= $wishId ?>">
        <input type="hidden" name="step" value="<?= $step ?>">
        <button type="submit" class="btn <?= $class ?> btn-mini"><?= $text ?></button>
    </form>
    <?php
}
?>
            <section class="panel" id="panelWishlist">
                <form class="box" id="wishForm" method="post" action="index.php?page=wishlist" novalidate onsubmit="return checkWishForm()">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <input type="hidden" name="action" value="add">
                    <h2>Add a dream place</h2>
                    <div class="toolbar">
                        <label for="wishPlace" class="hidden">Place</label>
                        <input type="text" id="wishPlace" name="place" maxlength="40" placeholder="Place, e.g. Sajek Valley" value="<?= htmlspecialchars($wish["place"]) ?>">
                        <label for="wishCountry" class="hidden">Country</label>
                        <input type="text" id="wishCountry" name="country" maxlength="30" placeholder="Country" value="<?= htmlspecialchars($wish["country"]) ?>">
                        <label for="wishStage" class="hidden">Stage</label>
                        <select id="wishStage" name="stage">
                            <?php foreach (STAGES as $option): ?>
                                <option<?php if ($wish["stage"] === $option) echo " selected"; ?>><?= $option ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-coral">Add</button>
                    </div>
                    <small class="field-error" id="wishPlaceError"><?= htmlspecialchars($errors["place"] ?? "") ?></small>
                    <small class="field-error" id="wishCountryError"><?= htmlspecialchars($errors["country"] ?? "") ?></small>
                </form>

                <div class="board">
                    <?php foreach (STAGES as $position => $stage): ?>
                        <?php
                        // The cards of this lane only
                        $cards = [];
                        foreach ($wishes as $item) {
                            if ($item["stage"] === $stage) {
                                $cards[] = $item;
                            }
                        }
                        ?>
                        <div class="lane">
                            <h3><?= $stage ?> <span class="muted" id="count<?= $stage ?>">(<?= count($cards) ?>)</span></h3>
                            <div id="lane<?= $stage ?>">
                                <?php foreach ($cards as $item): ?>
                                    <div class="wish">
                                        <strong><?= htmlspecialchars($item["place"]) ?></strong><br>
                                        <span class="muted"><?= htmlspecialchars($item["country"]) ?></span>
                                        <div class="item-row">
                                            <span>
                                                <?php if ($position > 0) wishButton($item["wish_id"], "move", -1, "&larr;", "btn-light"); ?>
                                                <?php if ($position < 2) wishButton($item["wish_id"], "move", 1, "&rarr;", "btn-light"); ?>
                                            </span>
                                            <?php wishButton($item["wish_id"], "remove", 0, "&times;", "btn-danger"); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <?php if (count($cards) === 0): ?>
                                    <p class="muted">Nothing here yet.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
