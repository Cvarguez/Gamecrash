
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

$sql = "
    SELECT
        (SELECT COUNT(*) FROM games) AS total_games,
        (SELECT COUNT(*) FROM users) AS total_users,
        (SELECT COUNT(*) FROM purchases) AS total_purchases,
        (SELECT COUNT(*) FROM reviews) AS total_reviews,
        (SELECT COALESCE(SUM(purchase_price), 0)
            FROM purchases) AS total_revenue
";

$result = mysqli_query($conn, $sql);

$stats = mysqli_fetch_assoc($result);

echo json_encode($stats);
