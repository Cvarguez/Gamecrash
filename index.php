<?php
require_once __DIR__ . "/includes/session.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameCrash</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php require __DIR__ . "/includes/header.php"; ?>
    
<main>
    <h2>Explore Games</h2>
    <p>Discover your next favorite game.</p>

    <input
        type="text"
        id="search-bar"
        placeholder="Search for a game..."
        aria-label="Search for a game"
    >

    <div class="filters">

        <select id="genre-filter">
            <option value="">All Genres</option>
        </select>

        <select id="developer-filter">
            <option value="">All Developers</option>
        </select>

        <select id="price-filter">
            <option value="">All Prices</option>
            <option value="low">Under $30</option>
            <option value="mid">$30 - $40</option>
            <option value="high">Over $40</option>
        </select>

        <button id="reset-filters">Reset Filters</button>

    </div>

    <div id="game-container"></div>
</main>


    <script src="js/script.js"></script>

</body>
</html>
