<?php
/* views/provider/seats.php  -  Bus Seat Map (Member 4)
   From busSeatMap(): $buses, $bus (or null), $sold (seat => passenger), $ticket (the form), $errors
   js/seats.js marks picked seats and writes them into the hidden "seats" field. */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelSeats">
                <?php if ($bus === null): ?>
                    <div class="box"><p>You have no buses yet.</p></div>
                <?php else: ?>
                <div class="split">
                    <div class="box">
                        <!-- Choosing a departure opens index.php?page=seats&bus=ID (a GET form) -->
                        <form class="field" method="get" action="index.php">
                            <input type="hidden" name="page" value="seats">
                            <label for="busSelect">Departure</label>
                            <select id="busSelect" name="bus" onchange="this.form.submit()">
                                <?php foreach ($buses as $item): ?>
                                    <option value="<?= (int) $item["bus_id"] ?>"<?php if ($item["bus_id"] === $bus["bus_id"]) echo " selected"; ?>>
                                        <?= htmlspecialchars($item["name"] . ": " . $item["route"] . " (" . $item["travel_date"] . ")") ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                        <p id="busInfo">
                            <strong><?= htmlspecialchars($bus["route"]) ?></strong><br>
                            <?= htmlspecialchars($bus["travel_date"]) ?> at <?= htmlspecialchars($bus["depart_time"]) ?> &middot; ৳<?= number_format($bus["fare"]) ?> per seat
                        </p>
                        <p class="legend">
                            <span class="tag green">Free</span>
                            <span class="tag amber">Selected</span>
                            <span class="tag red">Sold</span>
                        </p>
                        <div class="bus">
                            <p class="muted">Driver &#9655;</p>
                            <div class="seat-grid" id="seatGrid">
                                <?php for ($seat = 1; $seat <= $bus["total_seats"]; $seat++): ?>
                                    <?php if (isset($sold[$seat])): ?>
                                        <button type="button" class="seat taken" disabled title="Sold to <?= htmlspecialchars($sold[$seat]["passenger_name"]) ?>"><?= $seat ?></button>
                                    <?php else: ?>
                                        <button type="button" class="seat<?php if (in_array($seat, $ticket["seats"], true)) echo " picked"; ?>" onclick="pickSeat(this, <?= $seat ?>)"><?= $seat ?></button>
                                    <?php endif; ?>
                                    <?php if ($seat % 4 === 2): ?><span></span><?php endif; ?>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <h3>Passengers</h3>
                        <div class="table-scroll">
                            <table class="grid-table">
                                <thead><tr><th>Seat</th><th>Passenger</th><th>Mobile</th><th></th></tr></thead>
                                <tbody id="passengerRows">
                                    <?php foreach ($sold as $seat => $row): ?>
                                        <tr>
                                            <td><?= (int) $seat ?></td>
                                            <td><?= htmlspecialchars($row["passenger_name"]) ?></td>
                                            <td><?= htmlspecialchars($row["phone"]) ?></td>
                                            <td>
                                                <form method="post" action="index.php?page=seats&amp;bus=<?= (int) $bus["bus_id"] ?>"
                                                      onsubmit="return confirm('Cancel the ticket of seat <?= (int) $seat ?>?')">
                                                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                                                    <input type="hidden" name="cancel_seat" value="<?= (int) $seat ?>">
                                                    <button type="submit" class="btn btn-danger btn-mini">Cancel</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (count($sold) === 0): ?>
                                        <tr><td colspan="4">No tickets sold yet.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div>
                        <div class="tiles">
                            <div class="tile"><b id="seatsLeft"><?= $bus["total_seats"] - count($sold) ?></b><span>Seats left</span></div>
                            <div class="tile"><b id="seatSales">৳<?= number_format(count($sold) * $bus["fare"]) ?></b><span>Ticket sales</span></div>
                        </div>

                        <form class="box" id="ticketForm" method="post" novalidate
                              action="index.php?page=seats&amp;bus=<?= (int) $bus["bus_id"] ?>" onsubmit="return checkTickets()">
                            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                            <!-- js/seats.js writes the picked seats here, e.g. "3,4" -->
                            <input type="hidden" id="seatList" name="seats" value="<?= implode(",", $ticket["seats"]) ?>">
                            <input type="hidden" id="fare" value="<?= (int) $bus["fare"] ?>">
                            <h2>Sell tickets</h2>
                            <p>Selected seats: <strong id="pickedText">none</strong></p>
                            <small class="field-error" id="seatGridError"><?= htmlspecialchars($errors["seatGrid"] ?? "") ?></small>
                            <div class="field">
                                <label for="passenger">Passenger name</label>
                                <input type="text" id="passenger" name="passenger" maxlength="40" placeholder="e.g. Tarannum Afrin Afia" value="<?= htmlspecialchars($ticket["passenger"]) ?>">
                                <small class="field-error" id="passengerError"><?= htmlspecialchars($errors["passenger"] ?? "") ?></small>
                            </div>
                            <div class="field">
                                <label for="passPhone">Passenger mobile</label>
                                <input type="tel" id="passPhone" name="phone" maxlength="11" placeholder="01XXXXXXXXX" value="<?= htmlspecialchars($ticket["phone"]) ?>">
                                <small class="field-error" id="passPhoneError"><?= htmlspecialchars($errors["passPhone"] ?? "") ?></small>
                            </div>
                            <p class="notice good" id="fareLine">Fare: ৳0</p>
                            <div class="form-buttons">
                                <button type="submit" class="btn btn-coral">Confirm tickets</button>
                                <button type="button" class="btn btn-light" id="clearSeats" onclick="clearPicked()">Clear selection</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endif; ?>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
