
<?php
require_once __DIR__ . "/../includes/admin_auth.php";

header("Content-Type: application/json");
header("Cache-Control: no-store");

if (!isAdmin($conn)) {
    http_response_code(403);
    echo json_encode(["error" => "Access denied"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode(["error" => "Method not allowed"]);
    exit;
}

$sql = "
    SELECT
        purchases.id,
        users.username,
        games.id AS game_id,
        games.title,
        purchases.purchase_price,
        purchases.purchase_date
    FROM purchases
    JOIN users ON purchases.user_id = users.id
    JOIN games ON purchases.game_id = games.id
    ORDER BY purchases.purchase_date DESC,
             purchases.id DESC
";

try {
    $result = mysqli_query($conn, $sql);
    $purchases = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $purchases[] = $row;
    }

    echo json_encode($purchases);

} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    echo json_encode([
        "error" => "Unable to retrieve purchases"
    ]);
}
?>
