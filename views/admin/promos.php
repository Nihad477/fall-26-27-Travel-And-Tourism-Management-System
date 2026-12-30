<?php
/* views/admin/promos.php  -  Promo Codes (the Leader)
   Day 1: the HTML from the old admin.html. Later days fill it from MySQL. */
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
                                    <tbody id="promoRows"></tbody>
                                </table>
                            </div>
                        </div>

                        <form class="box" id="testForm" novalidate>
                            <h2>Try a code</h2>
                            <div class="two-col">
                                <div class="field">
                                    <label for="testCode">Code</label>
                                    <input type="text" id="testCode" placeholder="WINTER25">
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

                    <form class="box" id="promoForm" novalidate>
                        <h2>New promo code</h2>
                        <div class="field">
                            <label for="promoCode">Code</label>
                            <input type="text" id="promoCode" placeholder="CAPITAL letters + numbers">
                            <small class="field-error" id="promoCodeError"></small>
                        </div>
                        <div class="field">
                            <label for="promoPercent">Discount (%)</label>
                            <input type="number" id="promoPercent" min="5" max="50" placeholder="5 - 50">
                            <small class="field-error" id="promoPercentError"></small>
                        </div>
                        <div class="two-col">
                            <div class="field">
                                <label for="promoFrom">Starts</label>
                                <input type="date" id="promoFrom">
                                <small class="field-error" id="promoFromError"></small>
                            </div>
                            <div class="field">
                                <label for="promoTo">Ends</label>
                                <input type="date" id="promoTo">
                                <small class="field-error" id="promoToError"></small>
                            </div>
                        </div>
                        <div class="field">
                            <label for="promoNote">Note</label>
                            <input type="text" id="promoNote" placeholder="e.g. Victory day offer">
                        </div>
                        <button type="submit" class="btn btn-coral">Add code</button>
                    </form>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
