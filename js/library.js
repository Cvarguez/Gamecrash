
async function loadLibrary() {
    const container = document.getElementById("game-container");

    try {
        const response = await fetch("api/get_library.php");

        if (response.status === 401) {
            window.location.href = "login.php";
            return;
        }

        if (!response.ok) {
            throw new Error("Unable to load library");
        }

        const games = await response.json();

        container.innerHTML = "";

        document.getElementById("games-owned").textContent =
            games.length;

        const totalSpent = games.reduce((total, game) => {
            return total + Number(game.purchase_price);
        }, 0);

        document.getElementById("total-spent").textContent =
            "$" + totalSpent.toFixed(2);

        if (games.length === 0) {
            const message = document.createElement("p");
            message.textContent = "Your library is empty.";

            const storeLink = document.createElement("a");
            storeLink.href = "index.php";
            storeLink.textContent = "Explore the Store";
            storeLink.className = "back-link";

            container.append(message, storeLink);
            return;
        }

        games.forEach(game => {

            const card = document.createElement("a");
            card.className = "game-card";
            card.href = "game.php?id=" + game.id;

            const image = document.createElement("img");
            image.className = "game-cover";
            image.alt = game.title;

            if (game.image_url) {
                image.src = game.image_url;
            } else {
                image.hidden = true;
            }

            image.addEventListener("error", function() {
                image.style.display = "none";
            });

            const title = document.createElement("h3");
            title.textContent = game.title;

            const developer = document.createElement("p");
            developer.textContent = game.developer_name;

            const owned = document.createElement("span");
            owned.className = "owned-label";
            owned.textContent = "Owned";

            const price = document.createElement("p");
            price.textContent = "Paid: $" +
                Number(game.purchase_price).toFixed(2);

            const purchaseDate = document.createElement("p");
            purchaseDate.textContent = "Purchased: " +
                game.purchase_date.split(" ")[0];

            card.append(
                image,
                title,
                developer,
                owned,
                price,
                purchaseDate
            );

            container.appendChild(card);
        });

    } catch (error) {
        container.textContent = "Unable to load your library.";
        console.error(error);
    }
}

loadLibrary();
