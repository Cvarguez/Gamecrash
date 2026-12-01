
<?php

require_once "../config/db_connection.php";

header("Content-Type: application/json");

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid game ID"]);
    exit;
}

$sql = "
    SELECT
        games.id,
        games.title,
        games.description,
        games.price,
        games.release_date,
        games.image_url,
        developers.developer_name,
        GROUP_CONCAT(
            DISTINCT genres.genre_name
            SEPARATOR ', '
        ) AS genres
    FROM games
    JOIN developers
        ON games.developer_id = developers.id
    LEFT JOIN game_genres
        ON games.id = game_genres.game_id
    LEFT JOIN genres
        ON game_genres.genre_id = genres.id
    WHERE games.id = ?
    GROUP BY
        games.id,
        games.title,
        games.description,
        games.price,
        games.release_date,
        games.image_url,
        developers.developer_name
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$game = mysqli_fetch_assoc($result);

if (!$game) {
    http_response_code(404);
    echo json_encode(["error" => "Game not found"]);
    exit;
}

echo json_encode($game);

mysqli_stmt_close($stmt);

?>
