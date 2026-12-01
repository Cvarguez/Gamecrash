
let editingDeveloperId = null;
let editingGenreId = null;

const developerForm =
    document.getElementById("developer-form");

const genreForm =
    document.getElementById("genre-form");


function categoryCsrfToken() {

    return document.querySelector(
        'meta[name="csrf-token"]'
    ).content;
}


function categoryMessage(id, text, success = false) {

    const message = document.getElementById(id);

    message.textContent = text;

    message.style.color =
        success ? "#4ade80" : "#f87171";
}


function resetDeveloperForm() {

    editingDeveloperId = null;

    developerForm.reset();

    document.getElementById(
        "save-developer-button"
    ).textContent = "Add Developer";

    document.getElementById(
        "cancel-developer-button"
    ).hidden = true;

    categoryMessage("developer-message", "");
}


function resetGenreForm() {

    editingGenreId = null;

    genreForm.reset();

    document.getElementById(
        "save-genre-button"
    ).textContent = "Add Genre";

    document.getElementById(
        "cancel-genre-button"
    ).hidden = true;

    categoryMessage("genre-message", "");
}


function editDeveloper(developer) {

    editingDeveloperId = developer.id;

    document.getElementById(
        "developer-name"
    ).value = developer.developer_name;

    document.getElementById(
        "developer-country"
    ).value = developer.country || "";

    document.getElementById(
        "save-developer-button"
    ).textContent = "Save Changes";

    document.getElementById(
        "cancel-developer-button"
    ).hidden = false;

    categoryMessage("developer-message", "");
}


function editGenre(genre) {

    editingGenreId = genre.id;

    document.getElementById(
        "genre-name"
    ).value = genre.genre_name;

    document.getElementById(
        "save-genre-button"
    ).textContent = "Save Changes";

    document.getElementById(
        "cancel-genre-button"
    ).hidden = false;

    categoryMessage("genre-message", "");
}


function createCategoryRow(values, editAction) {

    const row = document.createElement("tr");

    values.forEach(value => {

        const cell = document.createElement("td");

        cell.textContent = value;

        row.appendChild(cell);
    });

    const actionCell = document.createElement("td");

    const editButton = document.createElement("button");

    editButton.type = "button";

    editButton.textContent = "Edit";

    editButton.className = "edit-review-button";

    editButton.addEventListener("click", editAction);

    actionCell.appendChild(editButton);

    row.appendChild(actionCell);

    return row;
}


async function loadCategories() {

    try {

        const response = await fetch(
            "api/get_game_options.php",
            { cache: "no-store" }
        );

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error);
        }

        const developerList =
            document.getElementById("developer-list");

        const genreList =
            document.getElementById("genre-list");

        developerList.innerHTML = "";

        genreList.innerHTML = "";

        data.developers.forEach(developer => {

            const row = createCategoryRow(

                [
                    developer.developer_name,
                    developer.country || "Not specified"
                ],

                () => editDeveloper(developer)
            );

            developerList.appendChild(row);
        });

        data.genres.forEach(genre => {

            const row = createCategoryRow(

                [genre.genre_name],

                () => editGenre(genre)
            );

            genreList.appendChild(row);
        });

    } catch (error) {

        showAdminMessage("Error: " + error.message);

        console.error(error);
    }
}


async function saveCategory(endpoint, method, data) {

    const response = await fetch(endpoint, {

        method: method,

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify({

            ...data,

            csrf_token: categoryCsrfToken()
        })
    });

    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.error);
    }

    return result;
}


developerForm.addEventListener("submit", async function(event) {

    event.preventDefault();

    const button =
        document.getElementById("save-developer-button");

    button.disabled = true;

    try {

        const result = await saveCategory(

            "api/save_developer.php",

            editingDeveloperId === null ? "POST" : "PUT",

            {
                developer_id: editingDeveloperId,

                developer_name:
                    document.getElementById(
                        "developer-name"
                    ).value.trim(),

                country:
                    document.getElementById(
                        "developer-country"
                    ).value.trim()
            }
        );

        resetDeveloperForm();

        categoryMessage(
            "developer-message",
            result.message,
            true
        );

        closeGameForm();

        await loadCategories();

        await loadAdminGames();

    } catch (error) {

        categoryMessage(
            "developer-message",
            "Error: " + error.message
        );

        console.error(error);

    } finally {

        button.disabled = false;
    }
});


genreForm.addEventListener("submit", async function(event) {

    event.preventDefault();

    const button =
        document.getElementById("save-genre-button");

    button.disabled = true;

    try {

        const result = await saveCategory(

            "api/save_genre.php",

            editingGenreId === null ? "POST" : "PUT",

            {
                genre_id: editingGenreId,

                genre_name:
                    document.getElementById(
                        "genre-name"
                    ).value.trim()
            }
        );

        resetGenreForm();

        categoryMessage(
            "genre-message",
            result.message,
            true
        );

        closeGameForm();

        await loadCategories();

        await loadAdminGames();

    } catch (error) {

        categoryMessage(
            "genre-message",
            "Error: " + error.message
        );

        console.error(error);

    } finally {

        button.disabled = false;
    }
});


document.getElementById("cancel-developer-button")
    .addEventListener("click", resetDeveloperForm);

document.getElementById("cancel-genre-button")
    .addEventListener("click", resetGenreForm);


loadCategories();
