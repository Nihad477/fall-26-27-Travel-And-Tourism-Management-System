<?php

require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelEarnings">
                <div class="tiles">
                    <div class="tile"><b id="earnTotal">৳<?= number_format($total) ?></b><span>My earnings (80%)</span></div>
                    <div class="tile"><b id="earnTrips"><?= count($paid) ?></b><span>Trips</span></div>
                    <div class="tile"><b id="earnPeople"><?= (int) $people ?></b><span>Travellers guided</span></div>
                </div>

                <div class="box">
                    <h2>Trip requests to answer</h2>
                    <div class="table-scroll">
                        <table class="grid-table">
                            <thead>
                                <tr>
                                    <th>Start</th>
                                    <th>Tour</th>
                                    <th>Traveller</th>
                                    <th>People</th>
                                    <th>Trip value</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="waitRows">
                                <?php foreach ($waiting as $trip): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($trip["start_date"]) ?></td>
                                        <td><?= htmlspecialchars($trip["tour_name"]) ?>
                                            <?php if ($trip["note"] !== ""): ?>
                                                <br><span class="muted">"<?= htmlspecialchars($trip["note"]) ?>"</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($trip["traveller"]) ?></td>
                                        <td><?= (int) $trip["people"] ?></td>
                                        <td>৳<?= number_format($trip["value"]) ?></td>
                                        <td>
                                            <form method="post" action="index.php?page=earnings" style="display:inline">
                                                <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                                                <input type="hidden" name="trip_id" value="<?= (int) $trip["trip_id"] ?>">
                                                <button type="submit" name="action" value="confirm" class="btn btn-ok btn-mini">Confirm</button>
                                                <button type="submit" name="action" value="cancel" class="btn btn-danger btn-mini"
                                                        onclick="return confirm('Cancel this trip request?')">Cancel</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (count($waiting) === 0): ?>
                                    <tr><td colspan="6">No requests are waiting.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="box">
                    <h2>Paid trips</h2>
                    <form class="toolbar" method="get" action="index.php">
                        <input type="hidden" name="page" value="earnings">
                        <label for="monthFilter" class="hidden">Month</label>
                        <select id="monthFilter" name="month" onchange="this.form.submit()">
                            <option value="">All months</option>
                            <?php foreach ($months as $option): ?>
                                <option value="<?= $option ?>"<?php if ($month === $option) echo " selected"; ?>><?= date("F Y", strtotime($option . "-01")) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="earnStatus" class="hidden">Status</label>
                        <select id="earnStatus" name="status" onchange="this.form.submit()">
                            <option value="">Confirmed + completed</option>
                            <option<?php if ($status === "Confirmed") echo " selected"; ?>>Confirmed</option>
                            <option<?php if ($status === "Completed") echo " selected"; ?>>Completed</option>
                        </select>
                    </form>
                    <div class="table-scroll">
                        <table class="grid-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Tour</th>
                                    <th>Traveller</th>
                                    <th>People</th>
                                    <th>Trip value</th>
                                    <th>My share</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="earnRows">
                                <?php foreach ($paid as $trip): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($trip["start_date"]) ?></td>
                                        <td><?= htmlspecialchars($trip["tour_name"]) ?></td>
                                        <td><?= htmlspecialchars($trip["traveller"]) ?></td>
                                        <td><?= (int) $trip["people"] ?></td>
                                        <td>৳<?= number_format($trip["value"]) ?></td>
                                        <td><strong>৳<?= number_format($trip["value"] * GUIDE_SHARE) ?></strong></td>
                                        <td><span class="tag <?= $trip["status"] === "Completed" ? "green" : "blue" ?>"><?= $trip["status"] ?></span></td>
                                        <td>
                                            <?php if ($trip["status"] === "Confirmed" && $trip["start_date"] <= date("Y-m-d")): ?>
                                                <form method="post" action="index.php?page=earnings">
                                                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                                                    <input type="hidden" name="trip_id" value="<?= (int) $trip["trip_id"] ?>">
                                                    <button type="submit" name="action" value="complete" class="btn btn-light btn-mini">Mark completed</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (count($paid) === 0): ?>
                                    <tr><td colspan="8">No paid trips for this choice.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="muted">TRAVESTRO keeps 20% as a service fee. Requested trips are not counted until they
                        are confirmed.</p>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
