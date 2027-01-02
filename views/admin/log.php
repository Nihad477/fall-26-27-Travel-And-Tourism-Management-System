<?php
/* views/admin/log.php  -  Activity Log (the Leader)
   From activityLog(): $rows, $counts, $keyword, $who, $days
   Every important action of every user is one row of the activity_log table. */
require __DIR__ . "/../partials/dash_top.php";

$whoOptions = ["" => "Everyone", "Admin" => "Admins", "Traveller" => "Travellers", "Guide" => "Tour Guides",
               "Provider" => "Service Providers", "Visitor" => "Visitors (sign up)"];
$dayOptions = [0 => "All time", 1 => "Last 24 hours", 7 => "Last 7 days", 30 => "Last 30 days"];
?>
            <section class="panel" id="panelLog">
                <div class="tiles">
                    <div class="tile"><b id="logToday"><?= (int) $counts["today"] ?></b><span>Actions today</span></div>
                    <div class="tile"><b id="logWeek"><?= (int) $counts["week"] ?></b><span>Last 7 days</span></div>
                    <div class="tile"><b id="logTotal"><?= (int) $counts["total"] ?></b><span>All actions</span></div>
                </div>

                <div class="box">
                    <!-- GET form: index.php?page=log&q=...&who=Guide&days=7 -->
                    <form class="toolbar" method="get" action="index.php">
                        <input type="hidden" name="page" value="log">
                        <label for="logSearch" class="hidden">Search</label>
                        <input type="text" id="logSearch" name="q" placeholder="Search action, name or username" value="<?= htmlspecialchars($keyword) ?>">
                        <label for="logWho" class="hidden">Who</label>
                        <select id="logWho" name="who" onchange="this.form.submit()">
                            <?php foreach ($whoOptions as $value => $text): ?>
                                <option value="<?= $value ?>"<?php if ($who === $value) echo " selected"; ?>><?= $text ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="logDays" class="hidden">When</label>
                        <select id="logDays" name="days" onchange="this.form.submit()">
                            <?php foreach ($dayOptions as $value => $text): ?>
                                <option value="<?= $value ?>"<?php if ($days === $value) echo " selected"; ?>><?= $text ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-light btn-mini">Search</button>
                    </form>

                    <p class="muted">Showing <?= count($rows) ?> action(s)<?php if (count($rows) === 200) echo " (the newest 200)"; ?>.</p>
                    <div class="table-scroll">
                        <table class="grid-table">
                            <thead>
                                <tr><th>When</th><th>Who</th><th>Role</th><th>Action</th></tr>
                            </thead>
                            <tbody id="logRows">
                                <?php foreach ($rows as $row): ?>
                                    <tr>
                                        <td><?= date("j M Y, g:i A", strtotime($row["created_at"])) ?></td>
                                        <?php if ($row["username"] !== null): ?>
                                            <td><strong><?= htmlspecialchars($row["full_name"]) ?></strong><br><span class="muted"><?= htmlspecialchars($row["username"]) ?></span></td>
                                            <td><?= roleName($row["role"]) ?></td>
                                        <?php else: ?>
                                            <td><span class="muted">Visitor</span></td>
                                            <td>-</td>
                                        <?php endif; ?>
                                        <td><?= htmlspecialchars($row["action"]) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (count($rows) === 0): ?>
                                    <tr><td colspan="4">No actions match.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
