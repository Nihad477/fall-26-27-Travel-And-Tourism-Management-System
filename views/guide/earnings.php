<?php

require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelEarnings">
                <div class="tiles">
                    <div class="tile"><b id="earnTotal">TK0</b><span>My earnings (80%)</span></div>
                    <div class="tile"><b id="earnTrips">0</b><span>Trips</span></div>
                    <div class="tile"><b id="earnPeople">0</b><span>Travellers guided</span></div>
                </div>

                <div class="box">
                    <div class="toolbar">
                        <label for="monthFilter" class="hidden">Month</label>
                        <select id="monthFilter"></select>
                        <label for="earnStatus" class="hidden">Status</label>
                        <select id="earnStatus">
                            <option value="">Confirmed + completed</option>
                            <option>Confirmed</option>
                            <option>Completed</option>
                        </select>
                    </div>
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
                                </tr>
                            </thead>
                            <tbody id="earnRows"></tbody>
                        </table>
                    </div>
                    <p class="muted">TRAVESTRO keeps 20% as a service fee. Requested trips are not counted until they
                        are confirmed.</p>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
