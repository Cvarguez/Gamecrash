
<?php

require_once "../includes/session.php";
require_once "../config/db_connection.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {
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

if (!$reviewId || $reviewId < 1) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid review ID"]);
    exit;
}

$sql = "
    DELETE FROM reviews
    WHERE id = ? AND user_id = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt, "ii", $reviewId, $userId
);

try {

    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) === 0) {

        http_response_code(404);

        echo json_encode([
            "error" => "Review not found"
        ]);

        exit;
    }

    echo json_encode([
        "message" => "Review deleted successfully!"
    ]);

} catch (mysqli_sql_exception $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Unable to delete review"
    ]);
}

mysqli_stmt_close($stmt);
