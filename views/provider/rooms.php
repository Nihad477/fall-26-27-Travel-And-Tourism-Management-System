<?php
/* views/provider/rooms.php  -  My Rooms (Member 4)
   From myRooms(): $room (the form), $errors, $editId, $roomCount
   The table rows come from js/rooms.js (api/rooms.php). */
require __DIR__ . "/../partials/dash_top.php";

// One field's error from PHP, ready to print
function roomError(array $errors, string $field): string
{
    return htmlspecialchars($errors[$field] ?? "");
}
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
                                <?php foreach (ROOM_TYPES as $type): ?>
                                    <option><?= $type ?></option>
                                <?php endforeach; ?>
                            </select>
                            <label for="openFilter" class="hidden">Status</label>
                            <select id="openFilter">
                                <option value="">Open + closed</option>
                                <option>Open</option>
                                <option>Closed</option>
                            </select>
                        </div>
                        <p class="muted" id="stayCount">Loading rooms...</p>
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
                        <!-- Used by js/rooms.js: the CSRF token for Delete, and "x of N rooms" -->
                        <input type="hidden" id="csrfToken" value="<?= csrfToken() ?>">
                        <input type="hidden" id="roomTotal" value="<?= (int) $roomCount ?>">
                    </div>

                    <form class="box" id="stayForm" method="post" novalidate
                          action="index.php?page=rooms<?php if ($editId > 0) echo "&edit=" . $editId; ?>"
                          onsubmit="return checkRoomForm()">
                        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">

                        <h2><?= $editId > 0 ? "Edit: " . htmlspecialchars($room["title"]) : "List a new room" ?></h2>

                        <div class="field">
                            <label for="stayTitle">Room name</label>
                            <input type="text" id="stayTitle" name="title" maxlength="50" placeholder="e.g. Hill View Double" value="<?= htmlspecialchars($room["title"]) ?>">
                            <small class="field-error" id="stayTitleError"><?= roomError($errors, "stayTitle") ?></small>
                        </div>
                        <div class="field">
                            <label for="stayType">Room type</label>
                            <select id="stayType" name="room_type">
                                <option value="">Choose</option>
                                <?php foreach (ROOM_TYPES as $type): ?>
                                    <option<?php if ($room["room_type"] === $type) echo " selected"; ?>><?= $type ?></option>
                                <?php endforeach; ?>
                            </select>
                            <small class="field-error" id="stayTypeError"><?= roomError($errors, "stayType") ?></small>
                        </div>
                        <div class="two-col">
                            <div class="field">
                                <label for="stayPrice">Price / night (৳)</label>
                                <input type="number" id="stayPrice" name="price" min="500" max="50000" value="<?= htmlspecialchars((string) $room["price"]) ?>">
                                <small class="field-error" id="stayPriceError"><?= roomError($errors, "stayPrice") ?></small>
                            </div>
                            <div class="field">
                                <label for="stayGuests">Max guests</label>
                                <input type="number" id="stayGuests" name="max_guests" min="1" max="8" value="<?= htmlspecialchars((string) $room["max_guests"]) ?>">
                                <small class="field-error" id="stayGuestsError"><?= roomError($errors, "stayGuests") ?></small>
                            </div>
                        </div>
                        <div class="field" id="facilityBox">
                            <span class="label">Facilities</span>
                            <?php foreach (FACILITIES as $facility): ?>
                                <label class="check"><input type="checkbox" name="facilities[]" value="<?= $facility ?>"<?php if (in_array($facility, explode(", ", $room["facilities"]), true)) echo " checked"; ?>> <?= $facility ?></label>
                            <?php endforeach; ?>
                            <small class="field-error" id="facilityBoxError"><?= roomError($errors, "facilityBox") ?></small>
                        </div>
                        <div class="field" id="stayStatus">
                            <span class="label">Status</span>
                            <label class="check"><input type="radio" name="status" value="Open"<?php if ($room["status"] === "Open") echo " checked"; ?>> Open for booking</label>
                            <label class="check"><input type="radio" name="status" value="Closed"<?php if ($room["status"] === "Closed") echo " checked"; ?>> Closed</label>
                            <small class="field-error" id="stayStatusError"><?= roomError($errors, "stayStatus") ?></small>
                        </div>
                        <div class="form-buttons">
                            <button type="submit" class="btn btn-coral"><?= $editId > 0 ? "Save changes" : "Add room" ?></button>
                            <a href="index.php?page=rooms" class="btn btn-light"><?= $editId > 0 ? "Cancel" : "Clear" ?></a>
                        </div>
                    </form>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
