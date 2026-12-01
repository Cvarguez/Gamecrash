
<?php

require_once __DIR__ . "/includes/admin_auth.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if (!isAdmin($conn)) {
    http_response_code(403);
    exit("Access denied. Administrator account required.");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

    <title>Admin Dashboard - GameCrash</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php require __DIR__ . "/includes/header.php"; ?>

    <main>

        <h2>Admin Dashboard</h2>

        <p>Manage your GameCrash marketplace.</p>

        <div class="admin-stats">

            <div class="stat-card">
                <p>Total Games</p>
                <h2 id="total-games">0</h2>
            </div>

            <div class="stat-card">
                <p>Registered Users</p>
                <h2 id="total-users">0</h2>
            </div>

            <div class="stat-card">
                <p>Total Purchases</p>
                <h2 id="total-purchases">0</h2>
            </div>

            <div class="stat-card">
                <p>Total Reviews</p>
                <h2 id="total-reviews">0</h2>
            </div>

            <div class="stat-card">
                <p>Total Revenue (Simulated)</p>
                <h2 id="total-revenue">$0.00</h2>
            </div>

        </div>

        <p id="admin-message" role="status"></p>

        <section class="admin-section">

           
<div class="admin-section-header">

<h2>Manage Games</h2>

<button type="button"
        id="add-game-button"
        class="purchase-button">
    + Add Game
</button>

</div>

<div id="game-form-container" hidden>

<h2 id="game-form-title">Add New Game</h2>

<form id="admin-game-form">

    <label for="game-title">Game Title</label>

    <input type="text"
           id="game-title"
           maxlength="150"
           required>

    <div class="admin-form-row">

        <div>
            <label for="game-price">Price ($)</label>

            <input type="number"
                   id="game-price"
                   min="0"
                   max="99999999.99"
                   step="0.01"
                   required>
        </div>

        <div>
            <label for="game-release-date">
                Release Date
            </label>

            <input type="date"
                   id="game-release-date"
                   required>
        </div>

    </div>

    <label for="game-developer">Developer</label>

    <select id="game-developer" required>
        <option value="">Select Developer</option>
    </select>

    <fieldset class="genre-fieldset">

        <legend>Genres</legend>

        <div id="game-genre-options"></div>

    </fieldset>

    <label for="game-description">Description</label>

    <textarea id="game-description"
              rows="5"
              maxlength="10000"
              required></textarea>

    <label for="game-image">Cover Image Path</label>

    <input type="text"
           id="game-image"
           maxlength="500"
           placeholder="images/example.jpg">

    <div class="admin-form-actions">

        <button type="submit"
                id="save-game-button"
                class="purchase-button">
            Add Game
        </button>

        <button type="button"
                id="cancel-game-button"
                class="cancel-edit-button">
            Cancel
        </button>

    </div>

    <p id="game-form-message" role="status"></p>

</form>

</div>


            <div class="admin-table-container">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Developer</th>
                            <th>Genres</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="admin-games"></tbody>

                </table>

            </div>

        </section>


<div class="admin-category-grid">

    <section class="admin-section">

        <h2>Manage Developers</h2>

        <form id="developer-form"
              class="category-form">

            <label for="developer-name">
                Developer Name
            </label>

            <input type="text"
                   id="developer-name"
                   maxlength="100"
                   required>

            <label for="developer-country">
                Country
            </label>

            <input type="text"
                   id="developer-country"
                   maxlength="100">

            <div class="admin-form-actions">

                <button type="submit"
                        id="save-developer-button"
                        class="purchase-button">
                    Add Developer
                </button>

                <button type="button"
                        id="cancel-developer-button"
                        class="cancel-edit-button"
                        hidden>
                    Cancel
                </button>

            </div>

            <p id="developer-message" role="status"></p>

        </form>

        <div class="admin-table-container">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>Developer</th>
                        <th>Country</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="developer-list"></tbody>

            </table>

        </div>

    </section>


    <section class="admin-section">

        <h2>Manage Genres</h2>

        <form id="genre-form"
              class="category-form">

            <label for="genre-name">
                Genre Name
            </label>

            <input type="text"
                   id="genre-name"
                   maxlength="50"
                   required>

            <div class="admin-form-actions">

                <button type="submit"
                        id="save-genre-button"
                        class="purchase-button">
                    Add Genre
                </button>

                <button type="button"
                        id="cancel-genre-button"
                        class="cancel-edit-button"
                        hidden>
                    Cancel
                </button>

            </div>

            <p id="genre-message" role="status"></p>

        </form>

        <div class="admin-table-container">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>Genre</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="genre-list"></tbody>

            </table>

        </div>

    </section>

</div>


<section class="admin-purchases-section">

    <h2>Purchase History</h2>

    <p>View and filter customer purchases.</p>

    <div class="purchase-filters">

        <input
            type="text"
            id="purchase-search"
            placeholder="Search customer..."
        >

        <select id="purchase-game-filter">
            <option value="">All Games</option>
        </select>

        <button
            type="button"
            id="refresh-purchases"
        >
            Refresh
        </button>

    </div>

    <p id="purchase-count"></p>
    <p id="purchase-history-message"></p>

    <div class="purchase-table-wrapper">

        <table class="admin-table purchase-history-table">

            <thead>
                <tr>
                    <th>Purchase ID</th>
                    <th>Customer</th>
                    <th>Game</th>
                    <th>Price Paid</th>
                    <th>Purchase Date</th>
                </tr>
            </thead>

            <tbody id="admin-purchases"></tbody>

        </table>

    </div>

</section>


    </main>

    <script src="js/admin.js"></script>
<script src="js/admin_categories.js"></script>
<script src="js/admin_purchases.js"></script>

</body>
</html>
