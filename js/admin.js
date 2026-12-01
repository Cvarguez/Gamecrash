

let editingGameId = null;

const gameForm =
    document.getElementById("admin-game-form");

const gameFormContainer =
    document.getElementById("game-form-container");

const gameFormTitle =
    document.getElementById("game-form-title");

const saveGameButton =
    document.getElementById("save-game-button");

const gameFormMessage =
    document.getElementById("game-form-message");

const adminMessage =
    document.getElementById("admin-message");


function showAdminMessage(text, success = false) {

    adminMessage.textContent = text;

    adminMessage.style.color =
        success ? "#4ade80" : "#f87171";
}


async function loadAdminStats() {

    try {

        const response = await fetch(
            "api/get_admin_stats.php"
        );

        if (!response.ok) {
            throw new Error("Unable to retrieve statistics");
        }

        const stats = await response.json();

        document.getElementById("total-games").textContent =
            stats.total_games;

        document.getElementById("total-users").textContent =
            stats.total_users;

        document.getElementById("total-purchases").textContent =
            stats.total_purchases;

        document.getElementById("total-reviews").textContent =
            stats.total_reviews;

        document.getElementById("total-revenue").textContent =
            "$" + Number(stats.total_revenue).toFixed(2);

    } catch (error) {

        showAdminMessage("Error: " + error.message);

        console.error(error);
    }
}


async function loadAdminGames() {

    const tableBody =
        document.getElementById("admin-games");

    try {

        const response = await fetch(
            "api/get_games.php",
            { cache: "no-store" }
        );

        if (!response.ok) {
            throw new Error("Unable to retrieve games");
        }

        const games = await response.json();

        tableBody.innerHTML = "";

        games.forEach(game => {

            const row = document.createElement("tr");

            const values = [
                game.id,
                game.title,
                game.developer_name,
                game.genres || "Uncategorized",
                "$" + Number(game.price).toFixed(2)
            ];

            values.forEach(value => {

                const cell = document.createElement("td");

                cell.textContent = value;

                row.appendChild(cell);
            });

            const actionCell = document.createElement("td");

            const editButton = document.createElement("button");

            editButton.textContent = "Edit";

            editButton.className = "edit-review-button";

            editButton.addEventListener("click", function() {

                editGame(game.id);
            });

            
const deleteButton = document.createElement("button");

deleteButton.textContent = "Delete";

deleteButton.className = "delete-review-button";

deleteButton.addEventListener("click", function() {

    deleteGame(game.id, game.title);
});

actionCell.className = "admin-table-actions";

actionCell.append(editButton, deleteButton);


            row.appendChild(actionCell);

            tableBody.appendChild(row);
        });

    } catch (error) {

        showAdminMessage("Error: " + error.message);

        console.error(error);
    }
}


async function loadGameOptions() {

    const response = await fetch(
        "api/get_game_options.php",
        { cache: "no-store" }
    );

    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.error);
    }

    const developerSelect =
        document.getElementById("game-developer");

    developerSelect.innerHTML =
        '<option value="">Select Developer</option>';

    data.developers.forEach(developer => {

        const option = document.createElement("option");

        option.value = developer.id;

        option.textContent = developer.developer_name;

        developerSelect.appendChild(option);
    });

    const genreContainer =
        document.getElementById("game-genre-options");

    genreContainer.innerHTML = "";

    data.genres.forEach(genre => {

        const label = document.createElement("label");

        const checkbox = document.createElement("input");

        checkbox.type = "checkbox";

        checkbox.name = "genre";

        checkbox.value = genre.id;

        label.append(
            checkbox,
            document.createTextNode(genre.genre_name)
        );

        genreContainer.appendChild(label);
    });
}


function resetGameForm() {

    editingGameId = null;

    gameForm.reset();

    gameFormTitle.textContent = "Add New Game";

    saveGameButton.textContent = "Add Game";

    gameFormMessage.textContent = "";
}


function closeGameForm() {

    resetGameForm();

    gameFormContainer.hidden = true;
}


document.getElementById("add-game-button")
    .addEventListener("click", async function() {

        try {

            resetGameForm();

            await loadGameOptions();

            gameFormContainer.hidden = false;

            gameFormContainer.scrollIntoView({
                behavior: "smooth"
            });

        } catch (error) {

            showAdminMessage("Error: " + error.message);
        }
    });


document.getElementById("cancel-game-button")
    .addEventListener("click", closeGameForm);


async function editGame(gameId) {

    try {

        resetGameForm();

        await loadGameOptions();

        const response = await fetch(
            "api/get_admin_game.php?id=" +
            encodeURIComponent(gameId)
        );

        const game = await response.json();

        if (!response.ok) {
            throw new Error(game.error);
        }

        editingGameId = game.id;

        gameFormTitle.textContent = "Edit Game";

        saveGameButton.textContent = "Save Changes";

        document.getElementById("game-title").value =
            game.title;

        document.getElementById("game-price").value =
            game.price;

        document.getElementById("game-release-date").value =
            game.release_date || "";

        document.getElementById("game-developer").value =
            game.developer_id;

        document.getElementById("game-description").value =
            game.description || "";

        document.getElementById("game-image").value =
            game.image_url || "";

        document.querySelectorAll(
            'input[name="genre"]'
        ).forEach(checkbox => {

            checkbox.checked = game.genre_ids.includes(
                Number(checkbox.value)
            );
        });

        gameFormContainer.hidden = false;

        gameFormContainer.scrollIntoView({
            behavior: "smooth"
        });

    } catch (error) {

        showAdminMessage("Error: " + error.message);

        console.error(error);
    }
}


gameForm.addEventListener("submit", async function(event) {

    event.preventDefault();

    const genreIds = Array.from(
        document.querySelectorAll(
            'input[name="genre"]:checked'
        )
    ).map(checkbox => Number(checkbox.value));

    if (genreIds.length === 0) {

        gameFormMessage.textContent =
            "Please select at least one genre.";

        gameFormMessage.style.color = "#f87171";

        return;
    }

    const data = {

        game_id: editingGameId,

        title:
            document.getElementById("game-title").value.trim(),

        price:
            document.getElementById("game-price").value,

        release_date:
            document.getElementById("game-release-date").value,

        developer_id:
            document.getElementById("game-developer").value,

        description:
            document.getElementById("game-description").value.trim(),

        image_url:
            document.getElementById("game-image").value.trim(),

        genre_ids: genreIds,

        csrf_token:
            document.querySelector(
                'meta[name="csrf-token"]'
            ).content
    };

    const method = editingGameId !== null
        ? "PUT"
        : "POST";

    saveGameButton.disabled = true;

    try {

        const response = await fetch("api/save_game.php", {

            method: method,

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error);
        }

        closeGameForm();

        showAdminMessage(result.message, true);

        await loadAdminGames();

        await loadAdminStats();

    } catch (error) {

        gameFormMessage.textContent =
            "Error: " + error.message;

        gameFormMessage.style.color = "#f87171";

        console.error(error);

    } finally {

        saveGameButton.disabled = false;
    }
});


async function deleteGame(gameId, gameTitle) {

    const confirmed = confirm(
        'Are you sure you want to delete "' +
        gameTitle +
        '" from GameCrash?'
    );

    if (!confirmed) {
        return;
    }

    try {

        const response = await fetch("api/delete_game.php", {

            method: "DELETE",

            headers: {
                "Content-Type": "application/json"
            },

            body: JSON.stringify({

                game_id: gameId,

                csrf_token: document.querySelector(
                    'meta[name="csrf-token"]'
                ).content
            })
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.error);
        }

        closeGameForm();

        showAdminMessage(result.message, true);

        await loadAdminGames();

        await loadAdminStats();

    } catch (error) {

        showAdminMessage("Error: " + error.message);

        console.error(error);
    }
}

loadAdminStats();
loadAdminGames();
