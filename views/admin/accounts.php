<?php
/* views/admin/accounts.php  -  Accounts (the Leader)
   Day 1: the HTML from the old admin.html. Later days fill it from MySQL. */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelAccounts">
                <div class="tiles">
                    <div class="tile"><b id="countAll">0</b><span>All accounts</span></div>
                    <div class="tile"><b id="countTravelers">0</b><span>Travellers</span></div>
                    <div class="tile"><b id="countGuides">0</b><span>Guides</span></div>
                    <div class="tile"><b id="countPartners">0</b><span>Service Providers</span></div>
                    <div class="tile"><b id="countPending">0</b><span>Waiting</span></div>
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
                                <option value="admin">Admin</option>
                                <option value="traveler">Traveller</option>
                                <option value="guide">Guide</option>
                                <option value="provider">Service Provider</option>
                            </select>
                            <label for="statusFilter" class="hidden">Status</label>
                            <select id="statusFilter">
                                <option value="">All status</option>
                                <option>Active</option>
                                <option>Pending</option>
                                <option>Suspended</option>
                                <option>Rejected</option>
                            </select>
                        </div>
                        <p class="muted" id="accCount"></p>
                        <div class="table-scroll">
                            <table class="grid-table">
                                <thead>
                                    <tr><th>Name</th><th>Username</th><th>Role</th><th>Status</th><th>Joined</th><th></th></tr>
                                </thead>
                                <tbody id="accRows"></tbody>
                            </table>
                        </div>
                    </div>

                    <form class="box" id="accountForm" novalidate>
                        <h2 id="accFormTitle">Add an account</h2>

                        <div class="field">
                            <label for="accName">Full name</label>
                            <input type="text" id="accName">
                            <small class="field-error" id="accNameError"></small>
                        </div>
                        <div class="field">
                            <label for="accUser">Username</label>
                            <input type="text" id="accUser">
                            <small class="field-error" id="accUserError"></small>
                        </div>
                        <div class="field">
                            <label for="accEmail">Email</label>
                            <input type="email" id="accEmail">
                            <small class="field-error" id="accEmailError"></small>
                        </div>
                        <div class="field">
                            <label for="accPass">Password</label>
                            <input type="text" id="accPass" placeholder="at least 6 characters">
                            <small class="field-error" id="accPassError"></small>
                        </div>
                        <div class="field">
                            <label for="accRole">Role</label>
                            <select id="accRole">
                                <option value="">Choose a role</option>
                                <option value="admin">Admin</option>
                                <option value="traveler">Traveller</option>
                                <option value="guide">Guide</option>
                                <option value="provider">Service Provider</option>
                            </select>
                            <small class="field-error" id="accRoleError"></small>
                        </div>
                        <div class="field">
                            <span class="label">Status</span>
                            <label class="check"><input type="radio" name="accStatus" value="Active" checked> Active</label>
                            <label class="check"><input type="radio" name="accStatus" value="Pending"> Pending</label>
                            <label class="check"><input type="radio" name="accStatus" value="Suspended"> Suspended</label>
                        </div>

                        <div class="form-buttons">
                            <button type="submit" class="btn btn-coral" id="accSaveBtn">Add account</button>
                            <button type="button" class="btn btn-light" id="accCancelBtn">Clear</button>
                        </div>
                    </form>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
