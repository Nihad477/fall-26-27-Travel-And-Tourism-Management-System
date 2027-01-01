<?php
/* views/admin/promos.php  -  Promo Codes (the Leader)
   From promoCodes(): $promos, $promo (the add form), $errors
   The "Try a code" box asks api/promos.php (js/promos.js). */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelPromos">
                <div class="split">
                    <div>
                        <div class="box">
                            <h2>All promo codes</h2>
                            <div class="table-scroll">
                                <table class="grid-table">
                                    <thead>
                                        <tr><th>Code</th><th>Off</th><th>Valid</th><th>State</th><th></th></tr>
                                    </thead>
                                    <tbody id="promoRows">
                                        <?php foreach ($promos as $item): ?>
                                            <?php $colour = $item["state"] === "Active" ? "green" : ($item["state"] === "Upcoming" ? "amber" : "red"); ?>
                                            <tr>
                                                <td><strong><?= htmlspecialchars($item["code"]) ?></strong><br><span class="muted"><?= htmlspecialchars($item["note"]) ?></span></td>
                                                <td><?= (int) $item["percent"] ?>%</td>
                                                <td><?= htmlspecialchars($item["starts_on"]) ?><br><?= htmlspecialchars($item["ends_on"]) ?></td>
                                                <td><span class="tag <?= $colour ?>"><?= $item["state"] ?></span></td>
                                                <td>
                                                    <form method="post" action="index.php?page=promos" onsubmit="return confirm('Delete code <?= htmlspecialchars($item["code"]) ?>?')">
                                                        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                                                        <input type="hidden" name="delete_id" value="<?= (int) $item["promo_id"] ?>">
                                                        <button type="submit" class="btn btn-danger btn-mini">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <?php if (count($promos) === 0): ?>
                                            <tr><td colspan="5">No promo codes yet.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Asks api/promos.php with fetch(); nothing is saved -->
                        <form class="box" id="testForm" novalidate onsubmit="return testPromo()">
                            <h2>Try a code</h2>
                            <div class="two-col">
                                <div class="field">
                                    <label for="testCode">Code</label>
                                    <input type="text" id="testCode" maxlength="12" placeholder="WINTER25">
                                    <small class="field-error" id="testCodeError"></small>
                                </div>
                                <div class="field">
                                    <label for="testAmount">Booking amount (৳)</label>
                                    <input type="number" id="testAmount" min="1" placeholder="10000">
                                    <small class="field-error" id="testAmountError"></small>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-light">Check</button>
                            <p class="result-line hidden" id="testResult"></p>
                        </form>
                    </div>

                    <form class="box" id="promoForm" method="post" action="index.php?page=promos" novalidate onsubmit="return checkPromoForm()">
                        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                        <h2>New promo code</h2>
                        <div class="field">
                            <label for="promoCode">Code</label>
                            <input type="text" id="promoCode" name="code" maxlength="12" placeholder="CAPITAL letters + numbers" value="<?= htmlspecialchars($promo["code"]) ?>" oninput="upperCaseCode()">
                            <small class="field-error" id="promoCodeError"><?= htmlspecialchars($errors["code"] ?? "") ?></small>
                        </div>
                        <div class="field">
                            <label for="promoPercent">Discount (%)</label>
                            <input type="number" id="promoPercent" name="percent" min="5" max="50" placeholder="5 - 50" value="<?= htmlspecialchars($promo["percent"]) ?>">
                            <small class="field-error" id="promoPercentError"><?= htmlspecialchars($errors["percent"] ?? "") ?></small>
                        </div>
                        <div class="two-col">
                            <div class="field">
                                <label for="promoFrom">Starts</label>
                                <input type="date" id="promoFrom" name="starts_on" value="<?= htmlspecialchars($promo["starts_on"]) ?>">
                                <small class="field-error" id="promoFromError"><?= htmlspecialchars($errors["starts_on"] ?? "") ?></small>
                            </div>
                            <div class="field">
                                <label for="promoTo">Ends</label>
                                <input type="date" id="promoTo" name="ends_on" value="<?= htmlspecialchars($promo["ends_on"]) ?>">
                                <small class="field-error" id="promoToError"><?= htmlspecialchars($errors["ends_on"] ?? "") ?></small>
                            </div>
                        </div>
                        <div class="field">
                            <label for="promoNote">Note</label>
                            <input type="text" id="promoNote" name="note" maxlength="80" placeholder="e.g. Victory day offer" value="<?= htmlspecialchars($promo["note"]) ?>">
                            <small class="field-error" id="promoNoteError"><?= htmlspecialchars($errors["note"] ?? "") ?></small>
                        </div>
                        <button type="submit" class="btn btn-coral">Add code</button>
                    </form>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
