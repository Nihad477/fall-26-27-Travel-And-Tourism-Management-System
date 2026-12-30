<?php
/* views/admin/approvals.php  -  Approval Desk (the Leader)
   Day 1: the HTML from the old admin.html. Later days fill it from MySQL. */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelApprovals">
                <div class="split">
                    <div>
                        <div class="box">
                            <h2>Waiting for approval</h2>
                            <div id="waitingList"></div>
                        </div>
                        <div class="box">
                            <h2>Decision history</h2>
                            <div id="historyList"></div>
                        </div>
                    </div>

                    <form class="box" id="decisionForm" novalidate>
                        <h2>Make a decision</h2>
                        <div class="field">
                            <label for="pickAccount">Account</label>
                            <select id="pickAccount"></select>
                            <small class="field-error" id="pickAccountError"></small>
                        </div>
                        <div class="field" id="decisionBox">
                            <span class="label">Decision</span>
                            <label class="check"><input type="radio" name="decision" value="Approved"> Approve</label>
                            <label class="check"><input type="radio" name="decision" value="Rejected"> Reject</label>
                            <small class="field-error" id="decisionBoxError"></small>
                        </div>
                        <div class="field">
                            <label for="reason">Note / reason <span class="counter" id="reasonCount">0 / 150</span></label>
                            <textarea id="reason" rows="4" maxlength="150" placeholder="Required when you reject"></textarea>
                            <small class="field-error" id="reasonError"></small>
                        </div>
                        <button type="submit" class="btn btn-plum">Save decision</button>
                    </form>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
