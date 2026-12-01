<?php
require_once __DIR__ . "/includes/session.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Details - GameCrash</title>
    <meta name="csrf-token"
      content="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php require __DIR__ . "/includes/header.php"; ?>

    <main>

        <a href="index.php" class="back-link">
            &larr; Back to Store
        </a>

        <div id="game-details">
            <p>Loading game...</p>
        </div>

        
<section class="reviews-section">

<h2>Customer Reviews</h2>

<div id="rating-summary">
    <p>Loading ratings...</p>
</div>

<div id="review-form-container" hidden>

<h3 id="review-form-title">Write a Review</h3>

    <form id="review-form">

        <p>Select your rating:</p>

        <div id="star-rating">

            <button type="button" data-rating="1"
                    aria-label="1 star">★</button>

            <button type="button" data-rating="2"
                    aria-label="2 stars">★</button>

            <button type="button" data-rating="3"
                    aria-label="3 stars">★</button>

            <button type="button" data-rating="4"
                    aria-label="4 stars">★</button>

            <button type="button" data-rating="5"
                    aria-label="5 stars">★</button>

        </div>

        <textarea
            id="review-comment"
            placeholder="Share your experience with this game..."
            maxlength="2000"
            rows="5"
            required
        ></textarea>

        <button type="submit" class="auth-button"
        id="review-submit-button">
    Submit Review
</button>

<button type="button" id="cancel-edit-button"
        class="cancel-edit-button" hidden>
    Cancel Edit
</button>

        <p id="review-message" role="status"></p>

    </form>

</div>

<p id="review-notice"></p>

<div id="reviews-container"></div>

</section>


    </main>

    <script src="js/game.js"></script>
<script src="js/reviews.js"></script>

</body>
</html>
