
async function loadGame() {
    const container = document.getElementById("game-details");

    const params = new URLSearchParams(window.location.search);
    const gameId = params.get("id");

    try {
        if (!gameId) {
            throw new Error("No game selected");
        }

        const response = await fetch(
            "api/get_game.php?id=" + encodeURIComponent(gameId)
        );

        if (!response.ok) {
            throw new Error("Game not found");
        }

        const game = await response.json();

        document.title = game.title + " - GameCrash";

        container.innerHTML = "";

        const image = document.createElement("img");
        image.alt = game.title;
        image.className = "detail-cover";

        if (game.image_url) {
            image.src = game.image_url;
        } else {
            image.hidden = true;
        }

        image.addEventListener("error", function() {
            image.hidden = true;
        });

        const info = document.createElement("div");
        info.className = "game-info";

        const title = document.createElement("h1");
        title.textContent = game.title;

        const developer = document.createElement("p");
        developer.textContent = "Developer: " + game.developer_name;

        const genres = document.createElement("p");
        genres.className = "detail-genres";
        genres.textContent = game.genres || "Uncategorized";

        const releaseDate = document.createElement("p");
        releaseDate.textContent = "Release Date: " +
            (game.release_date || "Unknown");

        const description = document.createElement("p");
        description.textContent = game.description;

        const price = document.createElement("h2");
        price.className = "detail-price";
        price.textContent = "$" + Number(game.price).toFixed(2);

        
const purchaseButton = document.createElement("button");
purchaseButton.className = "purchase-button";
purchaseButton.textContent = "Checking availability...";
purchaseButton.disabled = true;

const purchaseMessage = document.createElement("p");
purchaseMessage.className = "purchase-message";

try {
    const ownershipResponse = await fetch(
        "api/check_ownership.php?id=" + game.id
    );

    if (!ownershipResponse.ok) {
        throw new Error("Unable to check ownership");
    }

    const ownership = await ownershipResponse.json();

    if (ownership.owned) {
        purchaseButton.textContent = "Owned";
        purchaseButton.classList.add("owned-button");

    } else if (!ownership.logged_in) {
        purchaseButton.textContent = "Login to Purchase";
        purchaseButton.disabled = false;

        purchaseButton.addEventListener("click", function() {
            window.location.href = "login.php";
        });

    } else {
        purchaseButton.textContent = "Purchase Game";
        purchaseButton.disabled = false;

        purchaseButton.addEventListener("click", async function() {

            const confirmed = confirm(
                "Purchase " + game.title + " for $" +
                Number(game.price).toFixed(2) +
                "? This is a simulated purchase."
            );

            if (!confirmed) {
                return;
            }

            purchaseButton.disabled = true;

            try {
                const csrfToken = document.querySelector(
                    'meta[name="csrf-token"]'
                ).content;

                const response = await fetch("api/purchase.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        game_id: game.id,
                        csrf_token: csrfToken
                    })
                });

                const result = await response.json();

                if (response.ok) {
                    purchaseButton.textContent = "Owned";
                    purchaseButton.classList.add("owned-button");

                    purchaseMessage.textContent = result.message;
                    purchaseMessage.style.color = "#4ade80";

                } else if (response.status === 409) {
                    purchaseButton.textContent = "Owned";
                    purchaseButton.classList.add("owned-button");

                    purchaseMessage.textContent = result.error;

                } else {
                    purchaseMessage.textContent = result.error;
                    purchaseMessage.style.color = "#f87171";
                    purchaseButton.disabled = false;
                }

            } catch (error) {
                purchaseMessage.textContent =
                    "Unable to complete purchase.";

                purchaseMessage.style.color = "#f87171";
                purchaseButton.disabled = false;
            }
        });
    }

} catch (error) {
    purchaseButton.textContent = "Unavailable";
    purchaseMessage.textContent = "Unable to check ownership.";
}


info.append(
    title,
    developer,
    genres,
    releaseDate,
    description,
    price,
    purchaseButton,
    purchaseMessage
);

        container.append(image, info);

    } catch (error) {
        container.textContent = error.message;
        console.error(error);
    }
}

loadGame();
