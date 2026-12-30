<?php
/* views/traveller/converter.php  -  Currency Converter (Member 2)
   Day 1: the HTML from the old traveler.html. Later days fill it from MySQL. */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelConverter">
                <div class="split">
                    <form class="box" id="convertForm" novalidate>
                        <h2>Convert money</h2>
                        <div class="field">
                            <label for="convAmount">Amount</label>
                            <input type="number" id="convAmount" min="0" placeholder="e.g. 100">
                            <small class="field-error" id="convAmountError"></small>
                        </div>
                        <div class="two-col">
                            <div class="field">
                                <label for="convFrom">From</label>
                                <select id="convFrom"></select>
                            </div>
                            <div class="field">
                                <label for="convTo">To</label>
                                <select id="convTo"></select>
                                <small class="field-error" id="convToError"></small>
                            </div>
                        </div>
                        <div class="form-buttons">
                            <button type="submit" class="btn btn-coral">Convert</button>
                            <button type="button" class="btn btn-light" id="swapBtn">&#8645; Swap</button>
                        </div>
                        <p class="result-line hidden" id="convResult"></p>
                    </form>

                    <div class="box">
                        <h2>Today's sample rates</h2>
                        <p class="muted">Taka for 1 unit. These are fixed sample numbers for the prototype.</p>
                        <table class="grid-table">
                            <thead>
                                <tr>
                                    <th>Currency</th>
                                    <th>1 unit =</th>
                                </tr>
                            </thead>
                            <tbody id="rateRows"></tbody>
                        </table>
                    </div>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
