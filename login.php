<?php
require_once __DIR__ . "/includes/session.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GameCrash</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php require __DIR__ . "/includes/header.php"; ?>

    <main>

        <div class="auth-container">

            <h2>Welcome Back</h2>
            <p>Log in to your GameCrash account.</p>

            <form id="login-form">

                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    autocomplete="email"
                    required
                >

                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    autocomplete="current-password"
                    required
                >

                <button type="submit" class="auth-button">
                    Login
                </button>

                <p id="form-message" role="status"></p>

            </form>

            <p>
                Don't have an account?
                <a href="register.php">Register here</a>
            </p>

        </div>

    </main>

    <script src="js/login.js"></script>

</body>
</html>
