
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

$userId = $_SESSION["user_id"];

$gameId = filter_var(
    $data["game_id"] ?? null,
    FILTER_VALIDATE_INT
);

$rating = filter_var(
    $data["rating"] ?? null,
    FILTER_VALIDATE_INT
);

$comment = $data["comment"] ?? "";

if (!$gameId || $gameId < 1) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid game ID"]);
    exit;
}

if (!$rating || $rating < 1 || $rating > 5) {
    http_response_code(400);
    echo json_encode(["error" => "Rating must be between 1 and 5"]);
    exit;
}

if (!is_string($comment)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid comment"]);
    exit;
}

$comment = trim($comment);

if (empty($comment) || strlen($comment) > 2000) {
    http_response_code(400);
    echo json_encode([
        "error" => "Please enter a review of up to 2000 bytes"
    ]);
    exit;
}

$sql = "
    INSERT INTO reviews (user_id, game_id, rating, comment)
    SELECT user_id, game_id, ?, ?
    FROM purchases
    WHERE user_id = ? AND game_id = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "isii",
    $rating,
    $comment,
    $userId,
    $gameId
);

try {

    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) === 0) {
        http_response_code(403);
        echo json_encode([
            "error" => "You must own this game to review it"
        ]);
        exit;
    }

    http_response_code(201);

    echo json_encode([
        "message" => "Review submitted successfully!"
    ]);

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() === 1062) {
        http_response_code(409);

        echo json_encode([
            "error" => "You have already reviewed this game"
        ]);

    } else {
        http_response_code(500);

        echo json_encode([
            "error" => "Unable to submit review"
        ]);
    }
}

mysqli_stmt_close($stmt);
