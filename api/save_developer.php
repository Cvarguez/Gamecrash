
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

$name = $data["developer_name"] ?? "";
$country = $data["country"] ?? "";

if (!is_string($name) || !is_string($country)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid input"]);
    exit;
}

$name = trim($name);
$country = trim($country);

if ($name === "" || strlen($name) > 100 ||
    strlen($country) > 100) {

    http_response_code(400);

    echo json_encode([
        "error" => "Invalid developer information"
    ]);

    exit;
}

try {

    if ($method === "PUT") {

        $id = filter_var(
            $data["developer_id"] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode(["error" => "Invalid developer ID"]);
            exit;
        }

        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM developers WHERE id = ?"
        );

        mysqli_stmt_bind_param($check, "i", $id);
        mysqli_stmt_execute($check);

        $exists = mysqli_fetch_assoc(
            mysqli_stmt_get_result($check)
        );

        mysqli_stmt_close($check);

        if (!$exists) {
            http_response_code(404);
            echo json_encode(["error" => "Developer not found"]);
            exit;
        }

        $sql = "
            UPDATE developers
            SET developer_name = ?, country = ?
            WHERE id = ?
        ";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "ssi", $name, $country, $id
        );

        $message = "Developer updated successfully!";

    } else {

        $sql = "
            INSERT INTO developers (developer_name, country)
            VALUES (?, ?)
        ";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt, "ss", $name, $country
        );

        $message = "Developer added successfully!";
    }

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    http_response_code($method === "POST" ? 201 : 200);

    echo json_encode(["message" => $message]);

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "error" => "Unable to save developer"
    ]);
}
