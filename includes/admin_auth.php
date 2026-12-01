
<?php

require_once __DIR__ . "/session.php";
require_once __DIR__ . "/../config/db_connection.php";

function isAdmin($conn) {

    if (!isset($_SESSION["user_id"])) {
        return false;
    }

    $userId = $_SESSION["user_id"];

    $sql = "
        SELECT role
        FROM users
        WHERE id = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $user && $user["role"] === "admin";
}
