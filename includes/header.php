
<header>

    <h1>GameCrash</h1>

    <nav>

        <a href="index.php">Store</a>

        <?php if (isset($_SESSION["user_id"])): ?>
        <a href="library.php">My Library</a>
        <?php if (($_SESSION["role"] ?? "user") === "admin"): ?>

<a href="admin.php" class="admin-link">Admin</a>

<?php endif; ?>

            <span class="welcome-user">
                Welcome,
                <?= htmlspecialchars($_SESSION["username"]) ?>
            </span>

            <form action="logout.php" method="POST"
                  class="logout-form">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"
                >

                <button type="submit" class="logout-button">
                    Logout
                </button>

            </form>

        <?php else: ?>

            <a href="login.php">Login</a>
            <a href="register.php">Register</a>

        <?php endif; ?>

    </nav>

</header>
