<?php
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelTours">
                <div class="split">
                    <div>
                        <div class="toolbar">
                            <label for="tourSearch" class="hidden">Search</label>
                            <input type="text" id="tourSearch" placeholder="Search tour name or city">
                            <label for="tagFilter" class="hidden">Type</label>
                            <select id="tagFilter">
                                <option value="">All types</option>
                                <option>Nature</option>
                                <option>Beach</option>
                                <option>Adventure</option>
                                <option>Heritage</option>
                            </select>
                            <label for="levelFilter" class="hidden">Level</label>
                            <select id="levelFilter">
                                <option value="">All levels</option>
                                <option>Easy</option>
                                <option>Medium</option>
                                <option>Tough</option>
                            </select>
                        </div>
                        <p class="muted" id="tourCount"></p>
                        <div class="tour-grid" id="tourCards"></div>
                    </div>

                    <form class="box" id="tourForm" novalidate>
                        <h2 id="tourFormTitle">Publish a tour</h2>
                        <div class="field">
                            <label for="tourName">Tour name</label>
                            <input type="text" id="tourName" placeholder="e.g. Ratargul Swamp Day">
                            <small class="field-error" id="tourNameError"></small>
                        </div>
                        <div class="two-col">
                            <div class="field">
                                <label for="tourCity">City</label>
                                <select id="tourCity">
                                    <option value="">Choose</option>
                                    <option>Sreemangal</option>
                                    <option>Sylhet</option>
                                    <option>Saint Martin</option>
                                    <option>Cox's Bazar</option>
                                    <option>Bandarban</option>
                                    <option>Rangamati</option>
                                    <option>Sundarbans</option>
                                    <option>Dhaka</option>
                                </select>
                                <small class="field-error" id="tourCityError"></small>
                            </div>
                            <div class="field">
                                <label for="tourTag">Type</label>
                                <select id="tourTag">
                                    <option value="">Choose</option>
                                    <option>Nature</option>
                                    <option>Beach</option>
                                    <option>Adventure</option>
                                    <option>Heritage</option>
                                </select>
                                <small class="field-error" id="tourTagError"></small>
                            </div>
                            <div class="field">
                                <label for="tourDays">Days</label>
                                <input type="number" id="tourDays" min="1" max="15">
                                <small class="field-error" id="tourDaysError"></small>
                            </div>
                            <div class="field">
                                <label for="tourSeats">Seats</label>
                                <input type="number" id="tourSeats" min="1" max="40">
                                <small class="field-error" id="tourSeatsError"></small>
                            </div>
                        </div>
                        <div class="field">
                            <label for="tourPrice">Price per person (TK)</label>
                            <input type="number" id="tourPrice" min="500" max="100000">
                            <small class="field-error" id="tourPriceError"></small>
                        </div>
                        <div class="field">
                            <span class="label">Level</span>
                            <label class="check"><input type="radio" name="tourLevel" value="Easy" checked> Easy</label>
                            <label class="check"><input type="radio" name="tourLevel" value="Medium"> Medium</label>
                            <label class="check"><input type="radio" name="tourLevel" value="Tough"> Tough</label>
                        </div>
                        <div class="field">
                            <label for="tourSummary">Short summary <span class="counter" id="summaryCount">0 /
                                    250</span></label>
                            <textarea id="tourSummary" rows="3" maxlength="250"></textarea>
                            <small class="field-error" id="tourSummaryError"></small>
                        </div>
                        <div class="form-buttons">
                            <button type="submit" class="btn btn-coral" id="tourSaveBtn">Publish tour</button>
                            <button type="button" class="btn btn-light" id="tourCancelBtn">Clear</button>
                        </div>
                    </form>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
