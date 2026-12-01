
<?php

require_once "../includes/session.php";
require_once "../config/db_connection.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "PUT") {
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

$reviewId = filter_var(
    $data["review_id"] ?? null,
    FILTER_VALIDATE_INT
);

$rating = filter_var(
    $data["rating"] ?? null,
    FILTER_VALIDATE_INT
);

$comment = $data["comment"] ?? "";

if (!$reviewId || $reviewId < 1) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid review ID"]);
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

if ($comment === "" || strlen($comment) > 2000) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid review length"]);
    exit;
}

$checkSql = "
    SELECT id
    FROM reviews
    WHERE id = ? AND user_id = ?
";

$checkStmt = mysqli_prepare($conn, $checkSql);

mysqli_stmt_bind_param(
    $checkStmt, "ii", $reviewId, $userId
);

mysqli_stmt_execute($checkStmt);

$result = mysqli_stmt_get_result($checkStmt);

if (mysqli_num_rows($result) === 0) {
    http_response_code(404);
    echo json_encode(["error" => "Review not found"]);
    exit;
}

mysqli_stmt_close($checkStmt);

$sql = "
    UPDATE reviews
    SET rating = ?, comment = ?
    WHERE id = ? AND user_id = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "isii",
    $rating,
    $comment,
    $reviewId,
    $userId
);

try {

    mysqli_stmt_execute($stmt);

    echo json_encode([
        "message" => "Review updated successfully!"
    ]);

} catch (mysqli_sql_exception $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Unable to update review"
    ]);
}

mysqli_stmt_close($stmt);
