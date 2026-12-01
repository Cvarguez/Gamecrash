
<?php

require_once __DIR__ . "/includes/session.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Library - GameCrash</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php require __DIR__ . "/includes/header.php"; ?>

    <main>

        <h2>My Library</h2>

        <p>Welcome to your personal game collection.</p>

        <div class="library-stats">

            <div class="stat-card">
                <p>Games Owned</p>
                <h2 id="games-owned">0</h2>
            </div>

            <div class="stat-card">
                <p>Total Spent (Simulated)</p>
                <h2 id="total-spent">$0.00</h2>
            </div>

        </div>

        <div id="game-container">
            <p>Loading your library...</p>
        </div>

    </main>

    <script src="js/library.js"></script>

</body>
</html>
