
<?php

session_start();

require_once "../config/db_connection.php";

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$email = $data["email"] ?? "";
$password = $data["password"] ?? "";

if (!is_string($email) || !is_string($password)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid input"]);
    exit;
}

$email = trim($email);

if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode([
        "error" => "Email and password are required"
    ]);
    exit;
}

$sql = "
    SELECT id, username, email, password, role
    FROM users
    WHERE email = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user || !password_verify($password, $user["password"])) {
    http_response_code(401);

    echo json_encode([
        "error" => "Incorrect email or password"
    ]);

    exit;
}

session_regenerate_id(true);

$_SESSION["user_id"] = $user["id"];
$_SESSION["username"] = $user["username"];
$_SESSION["role"] = $user["role"];

echo json_encode([
    "message" => "Login successful!",
    "username" => $user["username"]
]);

mysqli_stmt_close($stmt);

?>
