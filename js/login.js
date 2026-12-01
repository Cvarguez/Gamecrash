
document.getElementById("login-form")
    .addEventListener("submit", async function(event) {

        event.preventDefault();

        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value;

        const message = document.getElementById("form-message");

        try {
            const response = await fetch("api/login.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    email: email,
                    password: password
                })
            });

            const result = await response.json();

            if (response.ok) {
                message.textContent = result.message;
                message.style.color = "#4ade80";

                setTimeout(function() {
                    window.location.href = "index.php";
                }, 1000);

            } else {
                message.textContent = result.error;
                message.style.color = "#f87171";
            }

        } catch (error) {
            message.textContent = "Unable to connect to the server.";
            message.style.color = "#f87171";
            console.error(error);
        }
    });
