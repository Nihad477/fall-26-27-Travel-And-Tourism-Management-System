<?php
require __DIR__ . "/../partials/dash_top.php";
?>
            <section class="panel" id="panelReviews">
                <div class="tiles">
                    <div class="tile"><b id="avgScore">0.0</b><span>Average rating</span></div>
                    <div class="tile"><b id="reviewTotal">0</b><span>Reviews</span></div>
                    <div class="tile"><b id="needReply">0</b><span>Need a reply</span></div>
                </div>

                <div class="box">
                    <div class="toolbar">
                        <label for="replyFilter" class="hidden">Show</label>
                        <select id="replyFilter">
                            <option value="all">All reviews</option>
                            <option value="todo">Needs reply</option>
                            <option value="done">Replied</option>
                        </select>
                        <label for="starFilter" class="hidden">Stars</label>
                        <select id="starFilter">
                            <option value="0">Any rating</option>
                            <option value="5">5 stars</option>
                            <option value="4">4 stars</option>
                            <option value="3">3 stars</option>
                            <option value="2">2 stars</option>
                            <option value="1">1 star</option>
                        </select>
                    </div>
                    <div id="reviewList"></div>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
