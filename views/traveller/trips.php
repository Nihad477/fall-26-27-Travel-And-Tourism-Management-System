<?php
/* views/traveller/trips.php  -  My Trips (Member 2)
   Day 1: the HTML from the old traveler.html. Later days fill it from MySQL. */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelTrips">
                <div class="tiles">
                    <div class="tile"><b id="nRequested">0</b><span>Requested</span></div>
                    <div class="tile"><b id="nConfirmed">0</b><span>Confirmed</span></div>
                    <div class="tile"><b id="nCompleted">0</b><span>Completed</span></div>
                </div>

                <div class="split">
                    <div class="box">
                        <h2>My trip requests</h2>
                        <p class="muted">Only <strong>Requested</strong> trips can be changed or deleted. Confirmed
                            trips are locked.</p>
                        <div class="toolbar">
                            <label for="tripSearch" class="hidden">Search</label>
                            <input type="text" id="tripSearch" placeholder="Search tour or city">
                            <label for="tripFilter" class="hidden">Status</label>
                            <select id="tripFilter">
                                <option value="">All trips</option>
                                <option>Requested</option>
                                <option>Confirmed</option>
                                <option>Completed</option>
                            </select>
                        </div>
                        <div class="table-scroll">
                            <table class="grid-table">
                                <thead>
                                    <tr>
                                        <th>Tour</th>
                                        <th>Start</th>
                                        <th>People</th>
                                        <th>Cost</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="tripRows"></tbody>
                            </table>
                        </div>
                    </div>

                    <form class="box" id="tripForm" novalidate>
                        <h2 id="tripFormTitle">Request a tour</h2>
                        <div class="field">
                            <label for="tripTour">Tour</label>
                            <select id="tripTour"></select>
                            <small class="field-error" id="tripTourError"></small>
                        </div>
                        <div class="two-col">
                            <div class="field">
                                <label for="tripDate">Start date</label>
                                <input type="date" id="tripDate">
                                <small class="field-error" id="tripDateError"></small>
                            </div>
                            <div class="field">
                                <label for="tripPeople">People</label>
                                <input type="number" id="tripPeople" min="1" max="10" value="1">
                                <small class="field-error" id="tripPeopleError"></small>
                            </div>
                        </div>
                        <div class="field">
                            <label for="tripPhone">Contact number</label>
                            <input type="tel" id="tripPhone" placeholder="01XXXXXXXXX">
                            <small class="field-error" id="tripPhoneError"></small>
                        </div>
                        <div class="field">
                            <label for="tripNote">Note for the guide <span class="counter" id="noteCount">0 /
                                    150</span></label>
                            <textarea id="tripNote" rows="3" maxlength="150"
                                placeholder="Food, pickup point, anything else"></textarea>
                        </div>
                        <p class="notice good" id="tripEstimate">Pick a tour to see the cost.</p>
                        <div class="form-buttons">
                            <button type="submit" class="btn btn-coral" id="tripSaveBtn">Send request</button>
                            <button type="button" class="btn btn-light" id="tripCancelBtn">Clear</button>
                        </div>
                    </form>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
