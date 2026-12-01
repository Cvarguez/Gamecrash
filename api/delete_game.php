
<?php

require_once "../includes/admin_auth.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit;
}

if (!isAdmin($conn)) {
    http_response_code(403);
    echo json_encode([
        "error" => "Administrator access required"
    ]);
    exit;
}

$data = json_decode(
    file_get_contents("php://input"),
    true
);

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

if (!$gameId || $gameId < 1) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid game ID"]);
    exit;
}

try {

    $sql = "DELETE FROM games WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $gameId);

    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) === 0) {

        http_response_code(404);

        echo json_encode([
            "error" => "Game not found"
        ]);

    } else {

        echo json_encode([
            "message" => "Game deleted successfully!"
        ]);
    }

    mysqli_stmt_close($stmt);

} catch (mysqli_sql_exception $e) {

    if ((int) $e->getCode() === 1451) {

        http_response_code(409);

        echo json_encode([
            "error" => "This game cannot be deleted because customers already own it."
        ]);

    } else {

        http_response_code(500);

        error_log($e->getMessage());

        echo json_encode([
            "error" => "Unable to delete game"
        ]);
    }
}
