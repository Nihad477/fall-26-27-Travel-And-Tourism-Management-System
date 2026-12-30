<?php
/* views/traveller/splitter.php  -  Expense Splitter (Member 2)
   Day 1: the HTML from the old traveler.html. Later days fill it from MySQL. */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelSplitter">
                <div class="split">
                    <div>
                        <div class="box">
                            <h2>Group expenses</h2>
                            <div class="table-scroll">
                                <table class="grid-table">
                                    <thead>
                                        <tr>
                                            <th>What</th>
                                            <th>Amount</th>
                                            <th>Paid by</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="expenseRows"></tbody>
                                </table>
                            </div>
                        </div>

                        <div class="box">
                            <h2>Who owes whom</h2>
                            <div class="tiles">
                                <div class="tile"><b id="totalSpent">৳0</b><span>Total spent</span></div>
                                <div class="tile"><b id="perHead">৳0</b><span>Each person's share</span></div>
                            </div>
                            <div id="balanceList"></div>
                        </div>
                    </div>

                    <div>
                        <form class="box" id="friendForm" novalidate>
                            <h2>Travel group</h2>
                            <div id="friendChips" class="chips"></div>
                            <div class="field">
                                <label for="friendName">Add a friend</label>
                                <input type="text" id="friendName" placeholder="First name">
                                <small class="field-error" id="friendNameError"></small>
                            </div>
                            <button type="submit" class="btn btn-light">Add friend</button>
                        </form>

                        <form class="box" id="expenseForm" novalidate>
                            <h2>Add an expense</h2>
                            <div class="field">
                                <label for="expTitle">What was it for?</label>
                                <input type="text" id="expTitle" placeholder="e.g. Bus tickets">
                                <small class="field-error" id="expTitleError"></small>
                            </div>
                            <div class="field">
                                <label for="expAmount">Amount (৳)</label>
                                <input type="number" id="expAmount" min="1">
                                <small class="field-error" id="expAmountError"></small>
                            </div>
                            <div class="field">
                                <label for="expPaidBy">Paid by</label>
                                <select id="expPaidBy"></select>
                                <small class="field-error" id="expPaidByError"></small>
                            </div>
                            <button type="submit" class="btn btn-coral">Add expense</button>
                        </form>
                    </div>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
