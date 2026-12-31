<?php
/* views/admin/approvals.php  -  Approval Desk (the Leader)
   From approvalDesk(): $waiting, $history, $form, $errors */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelApprovals">
                <div class="split">
                    <div>
                        <div class="box">
                            <h2>Waiting for approval</h2>
                            <?php foreach ($waiting as $person): ?>
                                <div class="item-card">
                                    <div class="item-row">
                                        <div>
                                            <h4><?= htmlspecialchars($person["full_name"]) ?></h4>
                                            <span class="muted">
                                                <?= roleName($person["role"]) ?> &middot; <?= htmlspecialchars($person["email"]) ?>
                                                &middot; waiting <?= (int) $person["waiting_days"] ?> day(s)
                                            </span>
                                            <?php if ($person["licence_no"] !== null): ?>
                                                <br><span class="muted">Licence <?= htmlspecialchars($person["licence_no"]) ?> &middot;
                                                    <?= (int) $person["years_exp"] ?> years &middot; <?= htmlspecialchars($person["region"]) ?></span>
                                            <?php elseif ($person["trade_no"] !== null): ?>
                                                <br><span class="muted">Trade licence <?= htmlspecialchars($person["trade_no"]) ?> &middot;
                                                    <?= htmlspecialchars($person["offer_type"]) ?> &middot; <?= htmlspecialchars($person["address"]) ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <button type="button" class="btn btn-ok btn-mini" onclick="quickPick(<?= (int) $person["user_id"] ?>)">Review</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <?php if (count($waiting) === 0): ?>
                                <p class="muted">Nobody is waiting. Nice work!</p>
                            <?php endif; ?>
                        </div>

                        <div class="box">
                            <h2>Decision history</h2>
                            <?php foreach ($history as $item): ?>
                                <div class="item-card <?= $item["decision"] === "Approved" ? "Low" : "High" ?>">
                                    <div class="item-row">
                                        <h4><?= htmlspecialchars($item["full_name"]) ?> <span class="muted">(<?= roleName($item["role"]) ?>)</span></h4>
                                        <span class="tag <?= $item["decision"] === "Approved" ? "green" : "red" ?>"><?= $item["decision"] ?></span>
                                    </div>
                                    <span class="muted"><?= date("j M Y", strtotime($item["decided_at"])) ?> &middot; by <?= htmlspecialchars($item["admin_name"]) ?></span>
                                    <?php if ($item["reason"] !== ""): ?> &middot; <?= htmlspecialchars($item["reason"]) ?><?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                            <?php if (count($history) === 0): ?>
                                <p class="muted">No decisions yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <form class="box" id="decisionForm" method="post" action="index.php?page=approvals" novalidate
                          onsubmit="return checkDecisionForm()">
                        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                        <h2>Make a decision</h2>

                        <div class="field">
                            <label for="pickAccount">Account</label>
                            <select id="pickAccount" name="user_id">
                                <option value=""><?= count($waiting) > 0 ? "Choose an account" : "No pending accounts" ?></option>
                                <?php foreach ($waiting as $person): ?>
                                    <option value="<?= (int) $person["user_id"] ?>"<?php if ($form["user_id"] === (string) $person["user_id"]) echo " selected"; ?>>
                                        <?= htmlspecialchars($person["full_name"]) ?> (<?= roleName($person["role"]) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="field-error" id="pickAccountError"><?= htmlspecialchars($errors["user_id"] ?? "") ?></small>
                        </div>
                        <div class="field" id="decisionBox">
                            <span class="label">Decision</span>
                            <label class="check"><input type="radio" name="decision" value="Approved"<?php if ($form["decision"] === "Approved") echo " checked"; ?>> Approve</label>
                            <label class="check"><input type="radio" name="decision" value="Rejected"<?php if ($form["decision"] === "Rejected") echo " checked"; ?>> Reject</label>
                            <small class="field-error" id="decisionBoxError"><?= htmlspecialchars($errors["decision"] ?? "") ?></small>
                        </div>
                        <div class="field">
                            <label for="reason">Note / reason <span class="counter" id="reasonCount"><?= strlen($form["reason"]) ?> / 150</span></label>
                            <textarea id="reason" name="reason" rows="4" maxlength="150" placeholder="Required when you reject"
                                      oninput="countReason()"><?= htmlspecialchars($form["reason"]) ?></textarea>
                            <small class="field-error" id="reasonError"><?= htmlspecialchars($errors["reason"] ?? "") ?></small>
                        </div>
                        <button type="submit" class="btn btn-plum">Save decision</button>
                    </form>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
