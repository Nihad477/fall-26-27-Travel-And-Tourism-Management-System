<?php
/* views/traveller/wishlist.php  -  Wishlist Board (Member 2)
   Day 1: the HTML from the old traveler.html. Later days fill it from MySQL. */
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelWishlist">
                <form class="box" id="wishForm" novalidate>
                    <h2>Add a dream place</h2>
                    <div class="toolbar">
                        <label for="wishPlace" class="hidden">Place</label>
                        <input type="text" id="wishPlace" placeholder="Place, e.g. Sajek Valley">
                        <label for="wishCountry" class="hidden">Country</label>
                        <input type="text" id="wishCountry" placeholder="Country">
                        <label for="wishStage" class="hidden">Stage</label>
                        <select id="wishStage">
                            <option>Dream</option>
                            <option>Planned</option>
                            <option>Visited</option>
                        </select>
                        <button type="submit" class="btn btn-coral">Add</button>
                    </div>
                    <small class="field-error" id="wishPlaceError"></small>
                    <small class="field-error" id="wishCountryError"></small>
                </form>

                <div class="board">
                    <div class="lane">
                        <h3>Dream <span class="muted" id="countDream"></span></h3>
                        <div id="laneDream"></div>
                    </div>
                    <div class="lane">
                        <h3>Planned <span class="muted" id="countPlanned"></span></h3>
                        <div id="lanePlanned"></div>
                    </div>
                    <div class="lane">
                        <h3>Visited <span class="muted" id="countVisited"></span></h3>
                        <div id="laneVisited"></div>
                    </div>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
