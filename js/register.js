
document.getElementById("register-form")
    .addEventListener("submit", async function(event) {

        event.preventDefault();

        const username = document.getElementById("username").value.trim();
        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value;

        const confirmPassword =
            document.getElementById("confirm-password").value;

        const message = document.getElementById("form-message");

        if (password !== confirmPassword) {
            message.textContent = "Passwords do not match.";
            message.style.color = "#f87171";
            return;
        }

        try {
            const response = await fetch("api/register.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    username: username,
                    email: email,
                    password: password
                })
            });

            const result = await response.json();

            if (response.ok) {
                message.textContent = result.message;
                message.style.color = "#4ade80";

                document.getElementById("register-form").reset();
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
