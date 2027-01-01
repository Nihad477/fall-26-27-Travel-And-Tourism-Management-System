<?php

require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelPlan">
                <?php if ($tour === null): ?>
                    <div class="box">
                        <p>Publish a tour first. <a href="index.php?page=tours">Go to My Tours</a></p>
                    </div>
                <?php else: ?>
                <div class="split">
                    <div class="box">
                        
                        <form method="get" action="index.php" class="field">
                            <input type="hidden" name="page" value="itinerary">
                            <label for="planTour">Tour</label>
                            <select id="planTour" name="tour" onchange="this.form.submit()">
                                <?php foreach ($myTours as $option): ?>
                                    <option value="<?= (int) $option["tour_id"] ?>"<?php if ($option["tour_id"] === $tour["tour_id"]) echo " selected"; ?>>
                                        <?= htmlspecialchars($option["name"]) ?> (<?= (int) $option["days"] ?> days)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </form>

                        <p class="muted" id="planInfo">
                            <?= count($stops) ?> stop(s) in <?= (int) $tour["days"] ?> day(s).
                            <?php if (count($emptyDays) > 0): ?>
                                Day <?= implode(", ", $emptyDays) ?> still empty.
                            <?php else: ?>
                                Every day has a plan.
                            <?php endif; ?>
                        </p>

                        <div class="timeline" id="planTimeline">
                            <?php $lastDay = 0; ?>
                            <?php foreach ($stops as $item): ?>
                                <?php if ($item["day_no"] !== $lastDay): ?>
                                    <h3>Day <?= (int) $item["day_no"] ?></h3>
                                    <?php $lastDay = $item["day_no"]; ?>
                                <?php endif; ?>
                                <div class="stop item-row">
                                    <span><strong><?= htmlspecialchars($item["start_time"]) ?></strong> &nbsp; <?= htmlspecialchars($item["activity"]) ?></span>
                                    <form method="post" action="index.php?page=itinerary&amp;tour=<?= (int) $tour["tour_id"] ?>"
                                          onsubmit="return confirm('Remove this stop?')">
                                        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                                        <input type="hidden" name="remove_id" value="<?= (int) $item["item_id"] ?>">
                                        <button type="submit" class="btn btn-danger btn-mini">Remove</button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                            <?php if (count($stops) === 0): ?>
                                <p class="muted">No stops yet. Add the first one.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <form class="box" id="planForm" method="post" novalidate
                          action="index.php?page=itinerary&amp;tour=<?= (int) $tour["tour_id"] ?>"
                          onsubmit="return checkStopForm()">
                        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                        <h2>Add a stop</h2>
                        <div class="two-col">
                            <div class="field">
                                <label for="planDay">Day</label>
                                <input type="number" id="planDay" name="day_no" min="1" max="<?= (int) $tour["days"] ?>" value="<?= htmlspecialchars($stop["day_no"]) ?>">
                                <small class="field-error" id="planDayError"><?= htmlspecialchars($errors["day_no"] ?? "") ?></small>
                            </div>
                            <div class="field">
                                <label for="planTime">Time</label>
                                <input type="time" id="planTime" name="start_time" value="<?= htmlspecialchars($stop["start_time"]) ?>">
                                <small class="field-error" id="planTimeError"><?= htmlspecialchars($errors["start_time"] ?? "") ?></small>
                            </div>
                        </div>
                        <div class="field">
                            <label for="planActivity">Activity</label>
                            <input type="text" id="planActivity" name="activity" maxlength="100" placeholder="e.g. Lunch at a local restaurant" value="<?= htmlspecialchars($stop["activity"]) ?>">
                            <small class="field-error" id="planActivityError"><?= htmlspecialchars($errors["activity"] ?? "") ?></small>
                        </div>
                        <button type="submit" class="btn btn-coral">Add to plan</button>
                    </form>
                </div>
                <?php endif; ?>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
