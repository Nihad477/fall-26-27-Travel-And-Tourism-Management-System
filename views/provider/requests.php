<?php
/* views/provider/requests.php  -  Booking Requests (Member 4)
   From bookingRequests(): $requests, $counts, $keyword, $status
   Accept and Decline are small POST forms with the CSRF token. */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelRequests">
                <div class="tiles">
                    <div class="tile"><b id="rWaiting"><?= (int) $counts["waiting"] ?></b><span>Waiting</span></div>
                    <div class="tile"><b id="rAccepted"><?= (int) $counts["accepted"] ?></b><span>Accepted</span></div>
                    <div class="tile"><b id="rDeclined"><?= (int) $counts["declined"] ?></b><span>Declined</span></div>
                    <div class="tile"><b id="rIncome">৳<?= number_format($counts["income"]) ?></b><span>Accepted value</span></div>
                </div>

                <div class="box">
                    <p class="muted">A request can be accepted only if the room is open, big enough, and free on those
                        nights. Accepting books the nights in the room calendar.</p>

                    <!-- The filters reload the page with GET: index.php?page=requests&q=...&status=Waiting -->
                    <form class="toolbar" method="get" action="index.php">
                        <input type="hidden" name="page" value="requests">
                        <label for="reqSearch" class="hidden">Search</label>
                        <input type="text" id="reqSearch" name="q" placeholder="Search guest or room" value="<?= htmlspecialchars($keyword) ?>">
                        <label for="reqFilter" class="hidden">Status</label>
                        <select id="reqFilter" name="status" onchange="this.form.submit()">
                            <option value="">All requests</option>
                            <?php foreach (REQUEST_STATUSES as $option): ?>
                                <option<?php if ($status === $option) echo " selected"; ?>><?= $option ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-light btn-mini">Search</button>
                    </form>

                    <div class="table-scroll">
                        <table class="grid-table">
                            <thead>
                                <tr>
                                    <th>Guest</th>
                                    <th>Room</th>
                                    <th>Check-in</th>
                                    <th>Nights</th>
                                    <th>Guests</th>
                                    <th>Bill</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="reqRows">
                                <?php foreach ($requests as $item): ?>
                                    <?php $colour = $item["status"] === "Accepted" ? "green" : ($item["status"] === "Waiting" ? "amber" : "red"); ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item["guest"]) ?></td>
                                        <td><?= htmlspecialchars($item["title"]) ?></td>
                                        <td><?= htmlspecialchars($item["check_in"]) ?></td>
                                        <td><?= (int) $item["nights"] ?></td>
                                        <td>
                                            <?= (int) $item["guests"] ?>
                                            <?php if ($item["guests"] > $item["max_guests"]): ?>
                                                <span class="tag red">too many</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>৳<?= number_format($item["bill"]) ?></td>
                                        <td><span class="tag <?= $colour ?>"><?= $item["status"] ?></span></td>
                                        <td>
                                            <?php if ($item["status"] === "Waiting"): ?>
                                                <form method="post" action="index.php?page=requests" style="display:inline">
                                                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                                                    <input type="hidden" name="request_id" value="<?= (int) $item["request_id"] ?>">
                                                    <button type="submit" name="answer" value="accept" class="btn btn-ok btn-mini">Accept</button>
                                                    <button type="submit" name="answer" value="decline" class="btn btn-danger btn-mini"
                                                            onclick="return confirm('Decline this request?')">Decline</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="muted">Done</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (count($requests) === 0): ?>
                                    <tr><td colspan="8">No requests.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
