<?php
/* views/provider/requests.php  -  Booking Requests (Member 4)
   Day 1: the HTML from the old provider.html. Later days fill it from MySQL. */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelRequests">
                <div class="tiles">
                    <div class="tile"><b id="rWaiting">0</b><span>Waiting</span></div>
                    <div class="tile"><b id="rAccepted">0</b><span>Accepted</span></div>
                    <div class="tile"><b id="rDeclined">0</b><span>Declined</span></div>
                    <div class="tile"><b id="rIncome">৳0</b><span>Accepted value</span></div>
                </div>

                <div class="box">
                    <p class="muted">A request can be accepted only if the room is open, big enough, and free on those
                        nights. Accepting blocks the nights in the room calendar.</p>
                    <div class="toolbar">
                        <label for="reqSearch" class="hidden">Search</label>
                        <input type="text" id="reqSearch" placeholder="Search guest or room">
                        <label for="reqFilter" class="hidden">Status</label>
                        <select id="reqFilter">
                            <option value="">All requests</option>
                            <option>Waiting</option>
                            <option>Accepted</option>
                            <option>Declined</option>
                        </select>
                    </div>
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
                            <tbody id="reqRows"></tbody>
                        </table>
                    </div>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
