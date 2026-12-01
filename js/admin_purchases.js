
let allPurchases = [];

const purchaseSearch = document.getElementById("purchase-search");

const purchaseGameFilter = document.getElementById(
    "purchase-game-filter"
);

const purchaseTable = document.getElementById("admin-purchases");

const purchaseCount = document.getElementById("purchase-count");

const purchaseHistoryMessage = document.getElementById(
    "purchase-history-message"
);


// Retrieve purchases from the PHP API
async function loadAdminPurchases() {

    purchaseHistoryMessage.textContent = "Loading purchases...";

    try {

        const response = await fetch(
            "api/get_admin_purchases.php",
            { cache: "no-store" }
        );

        const data = await response.json();

        if (!response.ok) {
            throw new Error(
                data.error || "Unable to load purchases"
            );
        }

        allPurchases = data;

        populatePurchaseFilters();
        filterPurchases();

        purchaseHistoryMessage.textContent = "";

    } catch (error) {

        allPurchases = [];
        populatePurchaseFilters();
        filterPurchases();

        purchaseHistoryMessage.textContent = error.message;

    }
}


// Populate the game dropdown
function populatePurchaseFilters() {

    const previousSelection = purchaseGameFilter.value;

    purchaseGameFilter.innerHTML =
        '<option value="">All Games</option>';

    const games = new Map();

    allPurchases.forEach(purchase => {
        games.set(
            String(purchase.game_id),
            purchase.title
        );
    });

    const sortedGames = [...games.entries()].sort(
        (a, b) => a[1].localeCompare(b[1])
    );

    sortedGames.forEach(([id, title]) => {

        const option = document.createElement("option");

        option.value = id;
        option.textContent = title;

        purchaseGameFilter.appendChild(option);

    });

    if (games.has(previousSelection)) {
        purchaseGameFilter.value = previousSelection;
    }
}


// Filter purchases by customer and game
function filterPurchases() {

    const search = purchaseSearch.value.toLowerCase().trim();

    const selectedGame = purchaseGameFilter.value;

    const filteredPurchases = allPurchases.filter(purchase => {

        const matchesCustomer = purchase.username
            .toLowerCase()
            .includes(search);

        const matchesGame =
            selectedGame === "" ||
            String(purchase.game_id) === selectedGame;

        return matchesCustomer && matchesGame;

    });

    displayPurchases(filteredPurchases);
}


// Display purchase records in the table
function displayPurchases(purchases) {

    purchaseTable.innerHTML = "";

    purchaseCount.textContent =
        `Showing ${purchases.length} of ${allPurchases.length} purchases`;

    if (purchases.length === 0) {

        const row = document.createElement("tr");
        const cell = document.createElement("td");

        cell.colSpan = 5;
        cell.textContent = "No purchases found.";

        row.appendChild(cell);
        purchaseTable.appendChild(row);

        return;
    }

    purchases.forEach(purchase => {

        const row = document.createElement("tr");

        const values = [
            purchase.id,
            purchase.username,
            purchase.title,
            "$" + Number(purchase.purchase_price).toFixed(2),
            purchase.purchase_date
        ];

        values.forEach(value => {

            const cell = document.createElement("td");

            cell.textContent = value;

            row.appendChild(cell);

        });

        purchaseTable.appendChild(row);

    });
}


// Event listeners
purchaseSearch.addEventListener("input", filterPurchases);

purchaseGameFilter.addEventListener("change", filterPurchases);

document.getElementById("refresh-purchases")
    .addEventListener("click", loadAdminPurchases);


// Load purchases when the dashboard opens
loadAdminPurchases();
