
<?php

require_once "../includes/session.php";
require_once "../config/db_connection.php";

header("Content-Type: application/json");
header("Cache-Control: no-store");

$gameId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$gameId || $gameId < 1) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid game ID"]);
    exit;
}

$sql = "
    SELECT
        reviews.id,
        reviews.user_id,
        users.username,
        reviews.rating,
        reviews.comment,
        reviews.created_at
    FROM reviews
    JOIN users ON reviews.user_id = users.id
    WHERE reviews.game_id = ?
    ORDER BY reviews.created_at DESC
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $gameId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$reviews = [];
$totalRating = 0;

while ($row = mysqli_fetch_assoc($result)) {

    $row["is_mine"] =
        isset($_SESSION["user_id"]) &&
        (int) $_SESSION["user_id"] === (int) $row["user_id"];

    unset($row["user_id"]);

    $totalRating += (int) $row["rating"];

    $reviews[] = $row;
}

$reviewCount = count($reviews);

$averageRating = $reviewCount > 0
    ? round($totalRating / $reviewCount, 1)
    : 0;

echo json_encode([
    "average_rating" => $averageRating,
    "review_count" => $reviewCount,
    "reviews" => $reviews
]);

mysqli_stmt_close($stmt);
