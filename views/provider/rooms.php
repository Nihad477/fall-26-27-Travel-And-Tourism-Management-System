<?php
/* views/provider/rooms.php  -  My Rooms (Member 4)
   Day 1: the HTML from the old provider.html. Later days fill it from MySQL. */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelStays">
                <div class="split">
                    <div class="box">
                        <h2>Rooms I offer</h2>
                        <div class="toolbar">
                            <label for="staySearch" class="hidden">Search</label>
                            <input type="text" id="staySearch" placeholder="Search room name or facility">
                            <label for="typeFilter" class="hidden">Type</label>
                            <select id="typeFilter">
                                <option value="">All types</option>
                                <option>Standard</option>
                                <option>Deluxe</option>
                                <option>Suite</option>
                                <option>Cottage</option>
                            </select>
                            <label for="openFilter" class="hidden">Status</label>
                            <select id="openFilter">
                                <option value="">Open + closed</option>
                                <option>Open</option>
                                <option>Closed</option>
                            </select>
                        </div>
                        <p class="muted" id="stayCount"></p>
                        <div class="table-scroll">
                            <table class="grid-table">
                                <thead>
                                    <tr>
                                        <th>Room</th>
                                        <th>Price / night</th>
                                        <th>Guests</th>
                                        <th>Facilities</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody id="stayRows"></tbody>
                            </table>
                        </div>
                    </div>

                    <form class="box" id="stayForm" novalidate>
                        <h2 id="stayFormTitle">List a new room</h2>
                        <div class="field">
                            <label for="stayTitle">Room name</label>
                            <input type="text" id="stayTitle" placeholder="e.g. Hill View Double">
                            <small class="field-error" id="stayTitleError"></small>
                        </div>
                        <div class="field">
                            <label for="stayType">Room type</label>
                            <select id="stayType">
                                <option value="">Choose</option>
                                <option>Standard</option>
                                <option>Deluxe</option>
                                <option>Suite</option>
                                <option>Cottage</option>
                            </select>
                            <small class="field-error" id="stayTypeError"></small>
                        </div>
                        <div class="two-col">
                            <div class="field">
                                <label for="stayPrice">Price / night (৳)</label>
                                <input type="number" id="stayPrice" min="500" max="50000">
                                <small class="field-error" id="stayPriceError"></small>
                            </div>
                            <div class="field">
                                <label for="stayGuests">Max guests</label>
                                <input type="number" id="stayGuests" min="1" max="8">
                                <small class="field-error" id="stayGuestsError"></small>
                            </div>
                        </div>
                        <div class="field" id="facilityBox">
                            <span class="label">Facilities</span>
                            <label class="check"><input type="checkbox" name="facility" value="AC"> AC</label>
                            <label class="check"><input type="checkbox" name="facility" value="WiFi"> WiFi</label>
                            <label class="check"><input type="checkbox" name="facility" value="Sea View"> Sea
                                View</label>
                            <label class="check"><input type="checkbox" name="facility" value="Kitchen"> Kitchen</label>
                            <label class="check"><input type="checkbox" name="facility" value="Garden"> Garden</label>
                            <small class="field-error" id="facilityBoxError"></small>
                        </div>
                        <div class="field">
                            <span class="label">Status</span>
                            <label class="check"><input type="radio" name="stayStatus" value="Open" checked> Open for
                                booking</label>
                            <label class="check"><input type="radio" name="stayStatus" value="Closed"> Closed</label>
                        </div>
                        <div class="form-buttons">
                            <button type="submit" class="btn btn-coral" id="staySaveBtn">Add room</button>
                            <button type="button" class="btn btn-light" id="stayCancelBtn">Clear</button>
                        </div>
                    </form>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
