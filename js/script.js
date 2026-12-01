

let allGames = [];

async function loadGames() {
    const container = document.getElementById("game-container");

    try {
        const response = await fetch("api/get_games.php");

        if (!response.ok) {
            throw new Error("Failed to load games");
        }

        allGames = await response.json();

        populateFilters();
        applyFilters();

    } catch (error) {
        container.textContent = "Unable to load games.";
        console.error(error);
    }
}

function populateFilters() {
    const genreFilter = document.getElementById("genre-filter");
    const developerFilter = document.getElementById("developer-filter");

    const genres = new Set();
    const developers = new Set();

    allGames.forEach(game => {
        if (game.genres) {
            game.genres.split(", ").forEach(genre => {
                genres.add(genre);
            });
        }

        developers.add(game.developer_name);
    });

    [...genres].sort().forEach(genre => {
        const option = document.createElement("option");
        option.value = genre;
        option.textContent = genre;
        genreFilter.appendChild(option);
    });

    [...developers].sort().forEach(developer => {
        const option = document.createElement("option");
        option.value = developer;
        option.textContent = developer;
        developerFilter.appendChild(option);
    });
}

function displayGames(games) {
    const container = document.getElementById("game-container");

    container.innerHTML = "";

    if (games.length === 0) {
        container.textContent = "No games found.";
        return;
    }

    games.forEach(game => {
        const card = document.createElement("a");
        card.className = "game-card";
        card.href = "game.php?id=" + game.id;
        const image = document.createElement("img");
        image.src = game.image_url || "";
        image.alt = game.title;
        image.className = "game-cover";

        image.addEventListener("error", function() {
        image.style.display = "none";
        });

        if (!game.image_url) {
        image.style.display = "none";
        }


        const title = document.createElement("h3");
        title.textContent = game.title;

        const developer = document.createElement("p");
        developer.textContent = game.developer_name;

        const genres = document.createElement("p");
        genres.className = "game-genres";
        genres.textContent = game.genres || "Uncategorized";

        const description = document.createElement("p");
        description.textContent = game.description;

        const price = document.createElement("h4");
        price.textContent = "$" + Number(game.price).toFixed(2);

        card.append(image, title, developer, genres, description, price);
        container.appendChild(card);
    });
}

function applyFilters() {
    const search = document.getElementById("search-bar").value.toLowerCase().trim();
    const genre = document.getElementById("genre-filter").value;
    const developer = document.getElementById("developer-filter").value;
    const price = document.getElementById("price-filter").value;

    const filteredGames = allGames.filter(game => {
        const gamePrice = Number(game.price);

        const matchesSearch = game.title.toLowerCase().includes(search);

        const matchesGenre =
            genre === "" ||
            (game.genres || "").split(", ").includes(genre);

        const matchesDeveloper =
            developer === "" ||
            game.developer_name === developer;

        let matchesPrice = true;

        if (price === "low") {
            matchesPrice = gamePrice < 30;
        } else if (price === "mid") {
            matchesPrice = gamePrice >= 30 && gamePrice <= 40;
        } else if (price === "high") {
            matchesPrice = gamePrice > 40;
        }

        return matchesSearch &&
               matchesGenre &&
               matchesDeveloper &&
               matchesPrice;
    });

    displayGames(filteredGames);
}

document.getElementById("search-bar")
    .addEventListener("input", applyFilters);

document.getElementById("genre-filter")
    .addEventListener("change", applyFilters);

document.getElementById("developer-filter")
    .addEventListener("change", applyFilters);

document.getElementById("price-filter")
    .addEventListener("change", applyFilters);

document.getElementById("reset-filters")
    .addEventListener("click", function() {
        document.getElementById("search-bar").value = "";
        document.getElementById("genre-filter").value = "";
        document.getElementById("developer-filter").value = "";
        document.getElementById("price-filter").value = "";

        applyFilters();
    });

loadGames();
