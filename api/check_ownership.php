
<?php

require_once "../includes/session.php";
require_once "../config/db_connection.php";

header("Content-Type: application/json");
header("Cache-Control: no-store");

if (!isset($_SESSION["user_id"])) {
    echo json_encode([
        "logged_in" => false,
        "owned" => false
    ]);
    exit;
}

$gameId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$userId = $_SESSION["user_id"];

if (!$gameId || $gameId < 1) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid game ID"]);
    exit;
}

$sql = "
    SELECT id
    FROM purchases
    WHERE user_id = ? AND game_id = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "ii", $userId, $gameId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$owned = mysqli_num_rows($result) > 0;

echo json_encode([
    "logged_in" => true,
    "owned" => $owned
]);

mysqli_stmt_close($stmt);
