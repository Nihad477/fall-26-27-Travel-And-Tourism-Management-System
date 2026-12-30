<?php
/* views/provider/seats.php  -  Bus Seat Map (Member 4)
   Day 1: the HTML from the old provider.html. Later days fill it from MySQL. */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelSeats">
                <div class="split">
                    <div class="box">
                        <div class="field">
                            <label for="busSelect">Departure</label>
                            <select id="busSelect"></select>
                        </div>
                        <p id="busInfo"></p>
                        <p class="legend">
                            <span class="tag green">Free</span>
                            <span class="tag amber">Selected</span>
                            <span class="tag red">Sold</span>
                        </p>
                        <div class="bus">
                            <p class="muted">Driver &#9655;</p>
                            <div class="seat-grid" id="seatGrid"></div>
                        </div>
                    </div>

                    <div>
                        <div class="tiles">
                            <div class="tile"><b id="seatsLeft">0</b><span>Seats left</span></div>
                            <div class="tile"><b id="seatSales">৳0</b><span>Ticket sales</span></div>
                        </div>

                        <form class="box" id="ticketForm" novalidate>
                            <h2>Sell tickets</h2>
                            <p>Selected seats: <strong id="pickedText">none</strong></p>
                            <small class="field-error" id="seatGridError"></small>
                            <div class="field">
                                <label for="passenger">Passenger name</label>
                                <input type="text" id="passenger" placeholder="e.g. Tarannum Afrin Afia">
                                <small class="field-error" id="passengerError"></small>
                            </div>
                            <div class="field">
                                <label for="passPhone">Passenger mobile</label>
                                <input type="tel" id="passPhone" placeholder="01XXXXXXXXX">
                                <small class="field-error" id="passPhoneError"></small>
                            </div>
                            <p class="notice good" id="fareLine">Fare: ৳0</p>
                            <div class="form-buttons">
                                <button type="submit" class="btn btn-coral">Confirm tickets</button>
                                <button type="button" class="btn btn-light" id="clearSeats">Clear selection</button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
