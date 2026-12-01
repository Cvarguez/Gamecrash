
<?php

require_once "../config/db_connection.php";

header("Content-Type: application/json");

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
    GROUP BY
        games.id,
        games.title,
        games.description,
        games.price,
        games.release_date,
        games.image_url,
        developers.developer_name
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(["error" => "Unable to retrieve games"]);
    exit;
}

$games = [];

while ($row = mysqli_fetch_assoc($result)) {
    $games[] = $row;
}

echo json_encode($games);

?>
