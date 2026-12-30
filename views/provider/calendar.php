<?php
/* views/provider/calendar.php  -  Room Calendar (Member 4)
   Day 1: the HTML from the old provider.html. Later days fill it from MySQL. */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelCalendar">
                <div class="box">
                    <div class="item-row">
                        <h2 id="weekLabel">This week</h2>
                        <span class="form-buttons">
                            <button type="button" class="btn btn-light btn-mini" id="prevWeek">&larr; Previous
                                week</button>
                            <button type="button" class="btn btn-light btn-mini" id="thisWeek">Today</button>
                            <button type="button" class="btn btn-light btn-mini" id="nextWeek">Next week &rarr;</button>
                        </span>
                    </div>
                    <p class="muted">Click a night to block it (for repairs or walk-in guests) or to free it again.</p>
                    <div class="table-scroll">
                        <table class="grid-table">
                            <thead id="calHead"></thead>
                            <tbody id="calBody"></tbody>
                        </table>
                    </div>
                    <p id="calSummary"></p>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
