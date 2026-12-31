<?php
/* views/admin/accounts.php  -  Accounts (the Leader)
   From manageAccounts(): $counts, $account (the form), $errors, $editId
   The table rows come from js/accounts.js (api/accounts.php). */
require __DIR__ . "/../partials/dash_top.php";

// One field's error from PHP, ready to print
function accountError(array $errors, string $field): string
{
    return htmlspecialchars($errors[$field] ?? "");
}
?>
            <section class="panel" id="panelAccounts">
                <div class="tiles">
                    <div class="tile"><b><?= (int) $counts["total"] ?></b><span>All accounts</span></div>
                    <div class="tile"><b><?= (int) $counts["travellers"] ?></b><span>Travellers</span></div>
                    <div class="tile"><b><?= (int) $counts["guides"] ?></b><span>Guides</span></div>
                    <div class="tile"><b><?= (int) $counts["providers"] ?></b><span>Service Providers</span></div>
                    <div class="tile"><b><?= (int) $counts["pending"] ?></b><span>Waiting</span></div>
                </div>

                <div class="split">
                    <div class="box">
                        <h2>All accounts</h2>
                        <div class="toolbar">
                            <label for="accSearch" class="hidden">Search</label>
                            <input type="text" id="accSearch" placeholder="Search name, username or email">
                            <label for="roleFilter" class="hidden">Role</label>
                            <select id="roleFilter">
                                <option value="">All roles</option>
                                <?php foreach (ROLES as $option): ?>
                                    <option value="<?= $option ?>"><?= roleName($option) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <label for="statusFilter" class="hidden">Status</label>
                            <select id="statusFilter">
                                <option value="">All status</option>
                                <?php foreach (STATUSES as $option): ?>
                                    <option><?= $option ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <p class="muted" id="accCount">Loading accounts...</p>
                        <div class="table-scroll">
                            <table class="grid-table">
                                <thead>
                                    <tr><th>Name</th><th>Username</th><th>Role</th><th>Status</th><th>Joined</th><th></th></tr>
                                </thead>
                                <tbody id="accRows"></tbody>
                            </table>
                        </div>
                        <!-- The Delete buttons that JavaScript builds send this token (CSRF) -->
                        <input type="hidden" id="csrfToken" value="<?= csrfToken() ?>">
                    </div>

                    <form class="box" id="accountForm" method="post" novalidate
                          action="index.php?page=accounts<?php if ($editId > 0) echo "&edit=" . $editId; ?>"
                          onsubmit="return checkAccountForm()">
                        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                        <input type="hidden" id="isEdit" value="<?= $editId > 0 ? "1" : "0" ?>">

                        <h2><?= $editId > 0 ? "Edit: " . htmlspecialchars($account["full_name"]) : "Add an account" ?></h2>

                        <div class="field">
                            <label for="accName">Full name</label>
                            <input type="text" id="accName" name="full_name" maxlength="60" value="<?= htmlspecialchars($account["full_name"]) ?>">
                            <small class="field-error" id="accNameError"><?= accountError($errors, "full_name") ?></small>
                        </div>
                        <div class="field">
                            <label for="accUser">Username</label>
                            <input type="text" id="accUser" name="username" maxlength="15" value="<?= htmlspecialchars($account["username"]) ?>">
                            <small class="field-error" id="accUserError"><?= accountError($errors, "username") ?></small>
                        </div>
                        <div class="field">
                            <label for="accEmail">Email</label>
                            <input type="email" id="accEmail" name="email" maxlength="100" value="<?= htmlspecialchars($account["email"]) ?>">
                            <small class="field-error" id="accEmailError"><?= accountError($errors, "email") ?></small>
                        </div>
                        <div class="field">
                            <label for="accPass">Password</label>
                            <!-- A password is never sent back to the page, not even after an error -->
                            <input type="password" id="accPass" name="password" maxlength="72"
                                   placeholder="<?= $editId > 0 ? "leave empty to keep the old one" : "at least 6 characters" ?>">
                            <small class="field-error" id="accPassError"><?= accountError($errors, "password") ?></small>
                        </div>
                        <div class="field">
                            <label for="accRole">Role</label>
                            <select id="accRole" name="role">
                                <option value="">Choose a role</option>
                                <?php foreach (ROLES as $option): ?>
                                    <option value="<?= $option ?>"<?php if ($account["role"] === $option) echo " selected"; ?>><?= roleName($option) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="field-error" id="accRoleError"><?= accountError($errors, "role") ?></small>
                        </div>
                        <div class="field" id="accStatus">
                            <span class="label">Status</span>
                            <?php foreach (STATUSES as $option): ?>
                                <label class="check"><input type="radio" name="status" value="<?= $option ?>"<?php if ($account["status"] === $option) echo " checked"; ?>> <?= $option ?></label>
                            <?php endforeach; ?>
                            <small class="field-error" id="accStatusError"><?= accountError($errors, "status") ?></small>
                        </div>

                        <div class="form-buttons">
                            <button type="submit" class="btn btn-coral"><?= $editId > 0 ? "Save changes" : "Add account" ?></button>
                            <a href="index.php?page=accounts" class="btn btn-light"><?= $editId > 0 ? "Cancel" : "Clear" ?></a>
                        </div>
                    </form>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
