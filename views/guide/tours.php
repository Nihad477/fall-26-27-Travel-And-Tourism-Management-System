<?php

require __DIR__ . "/../partials/dash_top.php";

function tourError(array $errors, string $field): string
{
    return htmlspecialchars($errors[$field] ?? "");
}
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
                                <?php foreach (TOUR_TAGS as $option): ?>
                                    <option><?= $option ?></option>
                                <?php endforeach; ?>
                            </select>
                            <label for="levelFilter" class="hidden">Level</label>
                            <select id="levelFilter">
                                <option value="">All levels</option>
                                <?php foreach (TOUR_LEVELS as $option): ?>
                                    <option><?= $option ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <p class="muted" id="tourCount">Loading tours...</p>
                        <div class="tour-grid" id="tourCards"></div>
                        
                        <input type="hidden" id="csrfToken" value="<?= csrfToken() ?>">
                    </div>

                    <form class="box" id="tourForm" method="post" novalidate
                          action="index.php?page=tours<?php if ($editId > 0) echo "&edit=" . $editId; ?>"
                          onsubmit="return checkTourForm()">
                        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                        <h2><?= $editId > 0 ? "Edit: " . htmlspecialchars($tour["name"]) : "Publish a tour" ?></h2>

                        <div class="field">
                            <label for="tourName">Tour name</label>
                            <input type="text" id="tourName" name="name" maxlength="60" placeholder="e.g. Ratargul Swamp Day" value="<?= htmlspecialchars($tour["name"]) ?>">
                            <small class="field-error" id="tourNameError"><?= tourError($errors, "name") ?></small>
                        </div>
                        <div class="two-col">
                            <div class="field">
                                <label for="tourCity">City</label>
                                <select id="tourCity" name="city">
                                    <option value="">Choose</option>
                                    <?php foreach (TOUR_CITIES as $option): ?>
                                        <option value="<?= htmlspecialchars($option) ?>"<?php if ($tour["city"] === $option) echo " selected"; ?>><?= htmlspecialchars($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="field-error" id="tourCityError"><?= tourError($errors, "city") ?></small>
                            </div>
                            <div class="field">
                                <label for="tourTag">Type</label>
                                <select id="tourTag" name="tag">
                                    <option value="">Choose</option>
                                    <?php foreach (TOUR_TAGS as $option): ?>
                                        <option<?php if ($tour["tag"] === $option) echo " selected"; ?>><?= $option ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="field-error" id="tourTagError"><?= tourError($errors, "tag") ?></small>
                            </div>
                            <div class="field">
                                <label for="tourDays">Days</label>
                                <input type="number" id="tourDays" name="days" min="1" max="15" value="<?= htmlspecialchars((string) $tour["days"]) ?>">
                                <small class="field-error" id="tourDaysError"><?= tourError($errors, "days") ?></small>
                            </div>
                            <div class="field">
                                <label for="tourSeats">Seats</label>
                                <input type="number" id="tourSeats" name="seats" min="1" max="40" value="<?= htmlspecialchars((string) $tour["seats"]) ?>">
                                <small class="field-error" id="tourSeatsError"><?= tourError($errors, "seats") ?></small>
                            </div>
                        </div>
                        <div class="field">
                            <label for="tourPrice">Price per person (৳)</label>
                            <input type="number" id="tourPrice" name="price" min="500" max="100000" value="<?= htmlspecialchars((string) $tour["price"]) ?>">
                            <small class="field-error" id="tourPriceError"><?= tourError($errors, "price") ?></small>
                        </div>
                        <div class="field" id="tourLevel">
                            <span class="label">Level</span>
                            <?php foreach (TOUR_LEVELS as $option): ?>
                                <label class="check"><input type="radio" name="level" value="<?= $option ?>"<?php if ($tour["level"] === $option) echo " checked"; ?>> <?= $option ?></label>
                            <?php endforeach; ?>
                            <small class="field-error" id="tourLevelError"><?= tourError($errors, "level") ?></small>
                        </div>
                        <div class="field">
                            <label for="tourSummary">Short summary <span class="counter" id="summaryCount"><?= strlen($tour["summary"]) ?> / 200</span></label>
                            <textarea id="tourSummary" name="summary" rows="3" maxlength="200" oninput="countSummary()"><?= htmlspecialchars($tour["summary"]) ?></textarea>
                            <small class="field-error" id="tourSummaryError"><?= tourError($errors, "summary") ?></small>
                        </div>
                        <div class="form-buttons">
                            <button type="submit" class="btn btn-coral"><?= $editId > 0 ? "Save changes" : "Publish tour" ?></button>
                            <a href="index.php?page=tours" class="btn btn-light"><?= $editId > 0 ? "Cancel" : "Clear" ?></a>
                        </div>
                    </form>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
