<?php
/* views/traveller/converter.php  -  Currency Converter (Member 2)
   From currencyConverter(): $rates, $form, $errors, $answer (null until a correct form is sent) */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelConverter">
                <div class="split">
                    <!-- A GET form: the answer opens as index.php?page=converter&amount=100&from=USD&to=BDT -->
                    <form class="box" id="convertForm" method="get" action="index.php" novalidate onsubmit="return checkConversion()">
                        <input type="hidden" name="page" value="converter">
                        <h2>Convert money</h2>
                        <div class="field">
                            <label for="convAmount">Amount</label>
                            <input type="number" id="convAmount" name="amount" min="0" step="0.01" placeholder="e.g. 100" value="<?= htmlspecialchars($form["amount"]) ?>">
                            <small class="field-error" id="convAmountError"><?= htmlspecialchars($errors["amount"] ?? "") ?></small>
                        </div>
                        <div class="two-col">
                            <div class="field">
                                <label for="convFrom">From</label>
                                <select id="convFrom" name="from">
                                    <?php foreach ($rates as $code => $rate): ?>
                                        <option value="<?= $code ?>"<?php if ($form["from"] === $code) echo " selected"; ?>><?= $code ?> - <?= htmlspecialchars($rate["name"]) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="field-error" id="convFromError"><?= htmlspecialchars($errors["from"] ?? "") ?></small>
                            </div>
                            <div class="field">
                                <label for="convTo">To</label>
                                <select id="convTo" name="to">
                                    <?php foreach ($rates as $code => $rate): ?>
                                        <option value="<?= $code ?>"<?php if ($form["to"] === $code) echo " selected"; ?>><?= $code ?> - <?= htmlspecialchars($rate["name"]) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="field-error" id="convToError"><?= htmlspecialchars($errors["to"] ?? "") ?></small>
                            </div>
                        </div>
                        <div class="form-buttons">
                            <button type="submit" class="btn btn-coral">Convert</button>
                            <button type="button" class="btn btn-light" id="swapBtn" onclick="swapCurrencies()">&#8645; Swap</button>
                        </div>
                        <?php if ($answer !== null): ?>
                            <p class="result-line" id="convResult">
                                <?= htmlspecialchars($form["amount"]) ?> <?= $form["from"] ?> =
                                <strong><?= number_format($answer, 2) ?> <?= $form["to"] ?></strong>
                            </p>
                        <?php endif; ?>
                    </form>

                    <div class="box">
                        <h2>Today's sample rates</h2>
                        <p class="muted">Taka for 1 unit, from the currency_rates table.</p>
                        <table class="grid-table">
                            <thead>
                                <tr>
                                    <th>Currency</th>
                                    <th>1 unit =</th>
                                </tr>
                            </thead>
                            <tbody id="rateRows">
                                <?php foreach ($rates as $code => $rate): ?>
                                    <?php if ($code !== "BDT"): ?>
                                        <tr>
                                            <td><?= $code ?> - <?= htmlspecialchars($rate["name"]) ?></td>
                                            <td>৳<?= number_format((float) $rate["taka"], $rate["taka"] < 10 ? 2 : 0) ?></td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
