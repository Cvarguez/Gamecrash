
const reviewParams = new URLSearchParams(window.location.search);
const reviewGameId = reviewParams.get("id");

let selectedRating = 0;
let editingReviewId = null;

const stars = document.querySelectorAll("#star-rating button");

const reviewForm = document.getElementById("review-form");

const formContainer =
    document.getElementById("review-form-container");

const formTitle =
    document.getElementById("review-form-title");

const submitButton =
    document.getElementById("review-submit-button");

const cancelButton =
    document.getElementById("cancel-edit-button");

const commentInput =
    document.getElementById("review-comment");

const message =
    document.getElementById("review-message");

const notice =
    document.getElementById("review-notice");


function getCsrfToken() {

    return document.querySelector(
        'meta[name="csrf-token"]'
    ).content;
}


function setRating(rating) {

    selectedRating = Number(rating);

    stars.forEach(button => {

        const active =
            Number(button.dataset.rating) <= selectedRating;

        button.classList.toggle("active-star", active);

        button.setAttribute(
            "aria-pressed",
            Number(button.dataset.rating) === selectedRating
        );
    });
}


stars.forEach(star => {

    star.addEventListener("click", function() {

        setRating(star.dataset.rating);
    });
});


function resetReviewForm() {

    editingReviewId = null;

    reviewForm.reset();

    setRating(0);

    formTitle.textContent = "Write a Review";

    submitButton.textContent = "Submit Review";

    cancelButton.hidden = true;

    message.textContent = "";
}


function editReview(review) {

    editingReviewId = review.id;

    formTitle.textContent = "Edit Your Review";

    submitButton.textContent = "Save Changes";

    cancelButton.hidden = false;

    commentInput.value = review.comment;

    setRating(review.rating);

    message.textContent = "";

    formContainer.hidden = false;

    formContainer.scrollIntoView({
        behavior: "smooth",
        block: "center"
    });
}


cancelButton.addEventListener("click", function() {

    resetReviewForm();

    loadReviews();
});


async function deleteReview(reviewId) {

    const confirmed = confirm(
        "Are you sure you want to delete your review?"
    );

    if (!confirmed) {
        return;
    }

    try {

        const response = await fetch("api/delete_review.php", {

            method: "DELETE",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({
                review_id: reviewId,
                csrf_token: getCsrfToken()
            })
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error);
        }

        resetReviewForm();

        await loadReviews();

        notice.textContent = result.message;

    } catch (error) {

        notice.textContent = "Error: " + error.message;

        console.error(error);
    }
}


async function loadReviews() {

    const container =
        document.getElementById("reviews-container");

    const summary =
        document.getElementById("rating-summary");

    formContainer.hidden = true;

    try {

        const response = await fetch(
            "api/get_reviews.php?id=" +
            encodeURIComponent(reviewGameId)
        );

        if (!response.ok) {
            throw new Error("Unable to load reviews");
        }

        const data = await response.json();

        container.innerHTML = "";

        notice.textContent = "";

        if (data.review_count === 0) {

            summary.textContent = "No ratings yet.";

        } else {

            summary.textContent =
                "★ " + Number(data.average_rating).toFixed(1) +
                " / 5 (" + data.review_count + " reviews)";
        }

        data.reviews.forEach(review => {

            const card = document.createElement("div");
            card.className = "review-card";

            const username = document.createElement("h3");
            username.textContent = review.username;

            const verified = document.createElement("span");
            verified.className = "verified-owner";
            verified.textContent = "Verified Owner";

            const rating = document.createElement("p");
            rating.className = "review-stars";

            rating.textContent =
                "★".repeat(Number(review.rating)) +
                "☆".repeat(5 - Number(review.rating));

            const comment = document.createElement("p");
            comment.className = "review-text";
            comment.textContent = review.comment;

            const date = document.createElement("p");
            date.className = "review-date";
            date.textContent = review.created_at.split(" ")[0];

            card.append(
                username,
                verified,
                rating,
                comment,
                date
            );

            if (review.is_mine) {

                const actions = document.createElement("div");
                actions.className = "review-actions";

                const editButton =
                    document.createElement("button");

                editButton.className = "edit-review-button";
                editButton.textContent = "Edit Review";

                editButton.addEventListener("click", function() {

                    editReview(review);
                });

                const deleteButton =
                    document.createElement("button");

                deleteButton.className = "delete-review-button";
                deleteButton.textContent = "Delete Review";

                deleteButton.addEventListener("click", function() {

                    deleteReview(review.id);
                });

                actions.append(editButton, deleteButton);

                card.appendChild(actions);
            }

            container.appendChild(card);
        });

        const ownershipResponse = await fetch(
            "api/check_ownership.php?id=" +
            encodeURIComponent(reviewGameId)
        );

        if (!ownershipResponse.ok) {
            throw new Error("Unable to check ownership");
        }

        const ownership = await ownershipResponse.json();

        const alreadyReviewed = data.reviews.some(
            review => review.is_mine
        );

        if (!ownership.logged_in) {

            notice.textContent = "Log in to review this game.";

        } else if (!ownership.owned) {

            notice.textContent =
                "You must purchase this game before reviewing it.";

        } else if (alreadyReviewed) {

            notice.textContent =
                "You can edit or delete your existing review.";

        } else {

            formContainer.hidden = false;
        }

    } catch (error) {

        notice.textContent = "Error: " + error.message;

        console.error(error);
    }
}


reviewForm.addEventListener("submit", async function(event) {

    event.preventDefault();

    const comment = commentInput.value.trim();

    if (selectedRating === 0) {

        message.textContent = "Please select a star rating.";

        message.style.color = "#f87171";

        return;
    }

    if (!comment) {

        message.textContent = "Please enter a review.";

        message.style.color = "#f87171";

        return;
    }

    const isEditing = editingReviewId !== null;

    const endpoint = isEditing
        ? "api/update_review.php"
        : "api/submit_review.php";

    const method = isEditing ? "PUT" : "POST";

    const requestData = {

        game_id: reviewGameId,

        rating: selectedRating,

        comment: comment,

        csrf_token: getCsrfToken()
    };

    if (isEditing) {

        requestData.review_id = editingReviewId;
    }

    submitButton.disabled = true;

    try {

        const response = await fetch(endpoint, {

            method: method,

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify(requestData)
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error);
        }

        resetReviewForm();

        await loadReviews();

        notice.textContent = result.message;

    } catch (error) {

        message.textContent = "Error: " + error.message;

        message.style.color = "#f87171";

        console.error(error);

    } finally {

        submitButton.disabled = false;
    }
});


loadReviews();
