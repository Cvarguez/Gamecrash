
<?php

require_once "../includes/admin_auth.php";

header("Content-Type: application/json");

if (!isAdmin($conn)) {
    http_response_code(403);
    echo json_encode([
        "error" => "Administrator access required"
    ]);
    exit;
}

$developersResult = mysqli_query(
    $conn,
    "SELECT id, developer_name, country
     FROM developers
     ORDER BY developer_name"
);

$genresResult = mysqli_query(
    $conn,
    "SELECT id, genre_name
     FROM genres
     ORDER BY genre_name"
);

$developers = [];
$genres = [];

while ($row = mysqli_fetch_assoc($developersResult)) {
    $developers[] = $row;
}

while ($row = mysqli_fetch_assoc($genresResult)) {
    $genres[] = $row;
}

echo json_encode([
    "developers" => $developers,
    "genres" => $genres
]);
