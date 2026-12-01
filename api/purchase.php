
<?php

require_once "../includes/session.php";
require_once "../config/db_connection.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit;
}

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["error" => "Please log in first"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$token = $data["csrf_token"] ?? "";

if (!is_string($token) ||
    !hash_equals($_SESSION["csrf_token"], $token)) {

    http_response_code(403);
    echo json_encode(["error" => "Invalid security token"]);
    exit;
}

$gameId = filter_var(
    $data["game_id"] ?? null,
    FILTER_VALIDATE_INT
);

$userId = $_SESSION["user_id"];

if (!$gameId || $gameId < 1) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid game ID"]);
    exit;
}

$sql = "
    INSERT INTO purchases (user_id, game_id, purchase_price)
    SELECT ?, id, price
    FROM games
    WHERE id = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "ii", $userId, $gameId);

try {
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) === 0) {
        http_response_code(404);
        echo json_encode(["error" => "Game not found"]);
        exit;
    }

    http_response_code(201);

    echo json_encode([
        "message" => "Purchase successful! Game added to your library."
    ]);

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() === 1062) {
        http_response_code(409);

        echo json_encode([
            "error" => "You already own this game"
        ]);

    } else {
        http_response_code(500);

        echo json_encode([
            "error" => "Unable to complete purchase"
        ]);
    }
}

mysqli_stmt_close($stmt);
