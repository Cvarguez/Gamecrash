
<?php

require_once "../config/db_connection.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$username = trim($data["username"] ?? "");
$email = trim($data["email"] ?? "");
$password = $data["password"] ?? "";

if (empty($username) || empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(["error" => "All fields are required"]);
    exit;
}

if (strlen($username) < 3 || strlen($username) > 50) {
    http_response_code(400);
    echo json_encode([
        "error" => "Username must be between 3 and 50 characters"
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid email address"]);
    exit;
}

if (strlen($password) < 8 || strlen($password) > 72) {
    http_response_code(400);
    echo json_encode([
        "error" => "Password must be between 8 and 72 bytes"
    ]);
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "
    INSERT INTO users (username, email, password)
    VALUES (?, ?, ?)
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $username,
    $email,
    $hashedPassword
);

try {
    mysqli_stmt_execute($stmt);

    http_response_code(201);

    echo json_encode([
        "message" => "Account created successfully!"
    ]);

} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
        http_response_code(409);

        echo json_encode([
            "error" => "Username or email already exists"
        ]);
    } else {
        http_response_code(500);

        echo json_encode([
            "error" => "Unable to create account"
        ]);
    }
}

mysqli_stmt_close($stmt);

?>
