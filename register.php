<?php
require_once __DIR__ . "/includes/session.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - GameCrash</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php require __DIR__ . "/includes/header.php"; ?>

    <main>

        <div class="auth-container">

            <h2>Create Account</h2>
            <p>Join GameCrash and start building your game library.</p>

            <form id="register-form">

                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    minlength="3"
                    maxlength="50"
                    required
                >

                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    maxlength="100"
                    required
                >

                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    minlength="8"
                    maxlength="72"
                    required
                >

                <label for="confirm-password">Confirm Password</label>
                <input
                    type="password"
                    id="confirm-password"
                    required
                >

                <button type="submit" class="auth-button">
                    Create Account
                </button>

                <p id="form-message" role="status"></p>

            </form>
            <p>
    Already have an account?
    <a href="login.php">Login here</a>
</p>

        </div>

    </main>

    <script src="js/register.js"></script>

</body>
</html>
