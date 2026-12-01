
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

$name = $data["genre_name"] ?? "";

if (!is_string($name)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid genre"]);
    exit;
}

$name = trim($name);

if ($name === "" || strlen($name) > 50) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid genre name"]);
    exit;
}

try {

    if ($method === "PUT") {

        $id = filter_var(
            $data["genre_id"] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid genre ID"]);
            exit;
        }

        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM genres WHERE id = ?"
        );

        mysqli_stmt_bind_param($check, "i", $id);
        mysqli_stmt_execute($check);

        $exists = mysqli_fetch_assoc(
            mysqli_stmt_get_result($check)
        );

        mysqli_stmt_close($check);

        if (!$exists) {
            http_response_code(404);
            echo json_encode(["error" => "Genre not found"]);
            exit;
        }

        $sql = "
            UPDATE genres
            SET genre_name = ?
            WHERE id = ?
        ";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "si", $name, $id);

        $message = "Genre updated successfully!";

    } else {

        $sql = "
            INSERT INTO genres (genre_name)
            VALUES (?)
        ";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "s", $name);

        $message = "Genre added successfully!";
    }

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    http_response_code($method === "POST" ? 201 : 200);

    echo json_encode(["message" => $message]);

} catch (mysqli_sql_exception $e) {

    if ((int) $e->getCode() === 1062) {

        http_response_code(409);

        echo json_encode([
            "error" => "This genre already exists"
        ]);

    } else {

        error_log($e->getMessage());

        http_response_code(500);

        echo json_encode([
            "error" => "Unable to save genre"
        ]);
    }
}
