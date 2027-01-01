<?php
/* views/provider/calendar.php  -  Room Calendar (Member 4)
   From roomCalendar(): $days (7 dates), $rooms, $taken ("room|date" => Booked/Blocked),
   $start, $previous, $next
   A Free or Blocked night is a button: js/calendar.js sends it to api/nights.php as JSON. */
require __DIR__ . "/../partials/dash_top.php";

$today = date("Y-m-d");
$freeTotal = 0;
?>
            <section class="panel" id="panelCalendar">
                <div class="box">
                    <div class="item-row">
                        <h2 id="weekLabel"><?= $days[0] ?> to <?= $days[6] ?></h2>
                        <span class="form-buttons">
                            <a href="index.php?page=calendar&amp;start=<?= $previous ?>" class="btn btn-light btn-mini" id="prevWeek">&larr; Previous week</a>
                            <a href="index.php?page=calendar" class="btn btn-light btn-mini" id="thisWeek">Today</a>
                            <a href="index.php?page=calendar&amp;start=<?= $next ?>" class="btn btn-light btn-mini" id="nextWeek">Next week &rarr;</a>
                        </span>
                    </div>
                    <p class="muted">Click a night to block it (for repairs or walk-in guests) or to free it again.
                        Booked nights come from accepted requests.</p>
                    <div class="table-scroll">
                        <table class="grid-table">
                            <thead id="calHead">
                                <tr>
                                    <th>Room</th>
                                    <?php foreach ($days as $day): ?>
                                        <th><?= date("D", strtotime($day)) ?><br><?= substr($day, 5) ?><?php if ($day === $today) echo " (today)"; ?></th>
                                    <?php endforeach; ?>
                                    <th>Free</th>
                                </tr>
                            </thead>
                            <tbody id="calBody">
                                <?php foreach ($rooms as $room): ?>
                                    <?php $free = 0; ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($room["title"]) ?></strong></td>
                                        <?php foreach ($days as $day): ?>
                                            <?php $state = $taken[$room["room_id"] . "|" . $day] ?? "Free"; ?>
                                            <td>
                                                <?php if ($room["status"] === "Closed"): ?>
                                                    <button type="button" class="cal-cell closed" disabled>Closed</button>
                                                <?php elseif ($state === "Booked"): ?>
                                                    <button type="button" class="cal-cell closed" disabled>Booked</button>
                                                <?php elseif ($day < $today): ?>
                                                    <button type="button" class="cal-cell <?= strtolower($state) ?>" disabled><?= $state ?></button>
                                                <?php else: ?>
                                                    <?php if ($state === "Free") $free = $free + 1; ?>
                                                    <button type="button" class="cal-cell <?= strtolower($state) ?>"
                                                            onclick="toggleNight(this, <?= (int) $room["room_id"] ?>, '<?= $day ?>')"><?= $state ?></button>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>
                                        <td class="free-count"><?= $free ?> / 7</td>
                                    </tr>
                                    <?php $freeTotal = $freeTotal + $free; ?>
                                <?php endforeach; ?>
                                <?php if (count($rooms) === 0): ?>
                                    <tr><td colspan="9">Add a room first.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <p id="calSummary"><strong id="freeTotal"><?= $freeTotal ?></strong> free room-nights in this week.</p>
                    <!-- api/nights.php needs this token inside the JSON (CSRF) -->
                    <input type="hidden" id="csrfToken" value="<?= csrfToken() ?>">
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
