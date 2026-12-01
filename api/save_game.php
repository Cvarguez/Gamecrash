
<?php

require_once "../includes/admin_auth.php";

header("Content-Type: application/json");

$method = $_SERVER["REQUEST_METHOD"];

if ($method !== "POST" && $method !== "PUT") {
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

function validationError($message) {

    http_response_code(400);

    echo json_encode(["error" => $message]);

    exit;
}

$isEditing = $method === "PUT";

$gameId = filter_var(
    $data["game_id"] ?? null,
    FILTER_VALIDATE_INT
);

$title = trim($data["title"] ?? "");
$description = trim($data["description"] ?? "");
$releaseDate = $data["release_date"] ?? "";
$imageUrl = trim($data["image_url"] ?? "");

$price = filter_var(
    $data["price"] ?? null,
    FILTER_VALIDATE_FLOAT
);

$developerId = filter_var(
    $data["developer_id"] ?? null,
    FILTER_VALIDATE_INT
);

$genreIds = $data["genre_ids"] ?? [];

if ($isEditing && (!$gameId || $gameId < 1)) {
    validationError("Invalid game ID");
}

if ($title === "" || strlen($title) > 150) {
    validationError("Invalid game title");
}

if ($description === "" || strlen($description) > 10000) {
    validationError("Invalid game description");
}

if ($price === false || $price < 0 || $price > 99999999.99) {
    validationError("Invalid game price");
}

if (!$developerId || $developerId < 1) {
    validationError("Please select a developer");
}

if (!is_array($genreIds) || count($genreIds) === 0) {
    validationError("Please select at least one genre");
}

$validatedGenres = [];

foreach ($genreIds as $genreId) {

    $id = filter_var($genreId, FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        validationError("Invalid genre");
    }

    $validatedGenres[] = $id;
}

$genreIds = array_unique($validatedGenres);

$date = DateTime::createFromFormat("!Y-m-d", $releaseDate);

if (!$date || $date->format("Y-m-d") !== $releaseDate) {
    validationError("Invalid release date");
}

if (strlen($imageUrl) > 500) {
    validationError("Image path is too long");
}

if ($imageUrl !== "" &&
    !preg_match(
        '#^images/[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp|gif)$#i',
        $imageUrl
    )) {

    validationError("Use a valid local image path");
}

mysqli_begin_transaction($conn);

try {

    if ($isEditing) {

        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM games WHERE id = ? FOR UPDATE"
        );

        mysqli_stmt_bind_param($check, "i", $gameId);
        mysqli_stmt_execute($check);

        $result = mysqli_stmt_get_result($check);

        if (mysqli_num_rows($result) === 0) {

            mysqli_stmt_close($check);
            mysqli_rollback($conn);

            http_response_code(404);

            echo json_encode([
                "error" => "Game not found"
            ]);

            exit;
        }

        mysqli_stmt_close($check);

        $sql = "
            UPDATE games
            SET title = ?,
                description = ?,
                price = ?,
                release_date = ?,
                developer_id = ?,
                image_url = ?
            WHERE id = ?
        ";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssdsisi",
            $title,
            $description,
            $price,
            $releaseDate,
            $developerId,
            $imageUrl,
            $gameId
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM game_genres WHERE game_id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $gameId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

    } else {

        $sql = "
            INSERT INTO games
            (
                title,
                description,
                price,
                release_date,
                developer_id,
                image_url
            )
            VALUES (?, ?, ?, ?, ?, ?)
        ";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssdsis",
            $title,
            $description,
            $price,
            $releaseDate,
            $developerId,
            $imageUrl
        );

        mysqli_stmt_execute($stmt);

        $gameId = mysqli_insert_id($conn);

        mysqli_stmt_close($stmt);
    }

    $sql = "
        INSERT INTO game_genres (game_id, genre_id)
        VALUES (?, ?)
    ";

    $stmt = mysqli_prepare($conn, $sql);

    foreach ($genreIds as $genreId) {

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $gameId,
            $genreId
        );

        mysqli_stmt_execute($stmt);
    }

    mysqli_stmt_close($stmt);

    mysqli_commit($conn);

    http_response_code($isEditing ? 200 : 201);

    echo json_encode([
        "message" => $isEditing
            ? "Game updated successfully!"
            : "Game added successfully!",
        "game_id" => $gameId
    ]);

} catch (Throwable $e) {

    mysqli_rollback($conn);

    error_log($e->getMessage());

    if ((int) $e->getCode() === 1452) {

        http_response_code(400);

        echo json_encode([
            "error" => "Selected developer or genre does not exist"
        ]);

    } else {

        http_response_code(500);

        echo json_encode([
            "error" => "Unable to save game"
        ]);
    }
}
