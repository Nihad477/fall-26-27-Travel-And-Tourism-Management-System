<?php

require __DIR__ . "/../partials/dash_top.php";

function starLine(int $count): string
{
    return str_repeat("★", $count) . str_repeat("☆", 5 - $count);
}
?>
            <section class="panel" id="panelReviews">
                <div class="tiles">
                    <div class="tile"><b id="avgScore"><?= number_format((float) $stats["average"], 1) ?></b><span>Average rating</span></div>
                    <div class="tile"><b id="reviewTotal"><?= (int) $stats["total"] ?></b><span>Reviews</span></div>
                    <div class="tile"><b id="needReply"><?= (int) $stats["need_reply"] ?></b><span>Need a reply</span></div>
                </div>

                <div class="box">
                    
                    <form class="toolbar" method="get" action="index.php">
                        <input type="hidden" name="page" value="reviews">
                        <label for="replyFilter" class="hidden">Show</label>
                        <select id="replyFilter" name="show" onchange="this.form.submit()">
                            <option value="all"<?php if ($show === "all") echo " selected"; ?>>All reviews</option>
                            <option value="todo"<?php if ($show === "todo") echo " selected"; ?>>Needs reply</option>
                            <option value="done"<?php if ($show === "done") echo " selected"; ?>>Replied</option>
                        </select>
                        <label for="starFilter" class="hidden">Stars</label>
                        <select id="starFilter" name="stars" onchange="this.form.submit()">
                            <option value="0">Any rating</option>
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <option value="<?= $i ?>"<?php if ($stars === $i) echo " selected"; ?>><?= $i ?> star<?= $i > 1 ? "s" : "" ?></option>
                            <?php endfor; ?>
                        </select>
                    </form>

                    <div id="reviewList">
                        <?php foreach ($reviews as $review): ?>
                            <?php $colour = $review["stars"] >= 4 ? "Low" : ($review["stars"] === 3 ? "Medium" : "High"); ?>
                            <div class="item-card <?= $colour ?>">
                                <div class="item-row">
                                    <h4><?= htmlspecialchars($review["traveller_name"]) ?></h4>
                                    <span class="stars"><?= starLine((int) $review["stars"]) ?></span>
                                </div>
                                <p class="muted"><?= htmlspecialchars($review["tour_name"]) ?> &middot; <?= date("j M Y", strtotime($review["created_at"])) ?></p>
                                <p>"<?= htmlspecialchars($review["comment"]) ?>"</p>

                                <?php if ($review["reply"] !== ""): ?>
                                    <p class="notice good"><strong>Your reply:</strong> <?= htmlspecialchars($review["reply"]) ?></p>
                                <?php else: ?>
                                    <form method="post" action="index.php?page=reviews" onsubmit="return checkReply(this)">
                                        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                                        <input type="hidden" name="review_id" value="<?= (int) $review["review_id"] ?>">
                                        <label for="reply<?= (int) $review["review_id"] ?>" class="hidden">Reply</label>
                                        <textarea id="reply<?= (int) $review["review_id"] ?>" name="reply" class="reply-box" rows="2" maxlength="300" placeholder="Write a polite reply..."></textarea>
                                        <button type="submit" class="btn btn-plum btn-mini">Send reply</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <?php if (count($reviews) === 0): ?>
                            <p class="muted">No reviews here.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
<?php require __DIR__ . "/../partials/dash_bottom.php"; ?>
