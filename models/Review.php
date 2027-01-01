<?php

function guideReviews(int $guideId, string $show, int $stars): array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT reviews.review_id, reviews.stars, reviews.comment, reviews.reply, reviews.created_at,
                tours.name AS tour_name, users.full_name AS traveller_name
         FROM reviews
         JOIN tours ON tours.tour_id = reviews.tour_id
         JOIN users ON users.user_id = reviews.traveller_id
         WHERE tours.guide_id = ?
           AND (? = 'all' OR (? = 'todo' AND reviews.reply = '') OR (? = 'done' AND reviews.reply <> ''))
           AND (? = 0 OR reviews.stars = ?)
         ORDER BY reviews.created_at DESC");
    mysqli_stmt_bind_param($stmt, "isssii", $guideId, $show, $show, $show, $stars, $stars);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $reviews = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $reviews[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $reviews;
}

function reviewStats(int $guideId): array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "SELECT COUNT(*) AS total, COALESCE(AVG(reviews.stars), 0) AS average, SUM(reviews.reply = '') AS need_reply
         FROM reviews JOIN tours ON tours.tour_id = reviews.tour_id
         WHERE tours.guide_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $guideId);
    mysqli_stmt_execute($stmt);
    $stats = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);
    return $stats;
}

function saveReply(int $reviewId, int $guideId, string $reply): bool
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn,
        "UPDATE reviews JOIN tours ON tours.tour_id = reviews.tour_id
         SET reviews.reply = ?
         WHERE reviews.review_id = ? AND tours.guide_id = ? AND reviews.reply = ''");
    mysqli_stmt_bind_param($stmt, "sii", $reply, $reviewId, $guideId);
    mysqli_stmt_execute($stmt);
    $saved = mysqli_stmt_affected_rows($stmt) > 0;
    mysqli_stmt_close($stmt);
    return $saved;
}
