
<?php

require_once "../includes/admin_auth.php";

header("Content-Type: application/json");
header("Cache-Control: no-store");

if (!isAdmin($conn)) {
    http_response_code(403);
    echo json_encode([
        "error" => "Administrator access required"
    ]);
    exit;
}

$gameId = filter_input(
    INPUT_GET,
    "id",
    FILTER_VALIDATE_INT
);

if (!$gameId || $gameId < 1) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid game ID"]);
    exit;
}

$sql = "
    SELECT id, title, description, price,
           release_date, developer_id, image_url
    FROM games
    WHERE id = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $gameId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$game = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$game) {
    http_response_code(404);
    echo json_encode(["error" => "Game not found"]);
    exit;
}

$sql = "
    SELECT genre_id
    FROM game_genres
    WHERE game_id = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $gameId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$genreIds = [];

while ($row = mysqli_fetch_assoc($result)) {
    $genreIds[] = (int) $row["genre_id"];
}

$game["genre_ids"] = $genreIds;

echo json_encode($game);

mysqli_stmt_close($stmt);
