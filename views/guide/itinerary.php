<?php
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelPlan">
                <div class="split">
                    <div class="box">
                        <div class="field">
                            <label for="planTour">Tour</label>
                            <span id="planTourHolder"></span>
                        </div>
                        <p class="muted" id="planInfo"></p>
                        <div class="timeline" id="planTimeline"></div>
                    </div>

                    <form class="box" id="planForm" novalidate>
                        <h2>Add a stop</h2>
                        <div class="two-col">
                            <div class="field">
                                <label for="planDay">Day</label>
                                <input type="number" id="planDay" min="1" value="1">
                                <small class="field-error" id="planDayError"></small>
                            </div>
                            <div class="field">
                                <label for="planTime">Time</label>
                                <input type="time" id="planTime">
                                <small class="field-error" id="planTimeError"></small>
                            </div>
                        </div>
                        <div class="field">
                            <label for="planActivity">Activity</label>
                            <input type="text" id="planActivity" placeholder="e.g. Lunch at a local restaurant">
                            <small class="field-error" id="planActivityError"></small>
                        </div>
                        <button type="submit" class="btn btn-coral">Add to plan</button>
                    </form>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
