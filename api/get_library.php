
<?php

require_once "../includes/session.php";
require_once "../config/db_connection.php";

header("Content-Type: application/json");
header("Cache-Control: no-store");

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["error" => "Please log in first"]);
    exit;
}

$userId = $_SESSION["user_id"];

$sql = "
    SELECT
        games.id,
        games.title,
        games.description,
        games.image_url,
        developers.developer_name,
        purchases.purchase_price,
        purchases.purchase_date
    FROM purchases
    JOIN games
        ON purchases.game_id = games.id
    JOIN developers
        ON games.developer_id = developers.id
    WHERE purchases.user_id = ?
    ORDER BY purchases.purchase_date DESC
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$library = [];

while ($row = mysqli_fetch_assoc($result)) {
    $library[] = $row;
}

echo json_encode($library);

mysqli_stmt_close($stmt);
