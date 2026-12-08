<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in – KeepNote</title>

    <!-- Shared stylesheet  -->
    <link rel="stylesheet" href="../../public/assets/css/style.css">
    <link rel="stylesheet" href="../../public/assets/css/auth.css">
</head>
<body class="auth-page">

    <main class="auth-container">

        <!-- Branding: the app name and a short tagline -->
        <header class="auth-brand">
            <a href="index.php?page=login" class="auth-brand__name">KeepNote</a>
            <p class="auth-brand__tagline">Your personal notes, all in one place.</p>
        </header>

        <section class="auth-card">
            <h1 class="auth-card__title">Welcome back</h1>
            <p class="auth-card__subtitle">Log in to see your notes.</p>

            <!-- Display Log in Error Message -->
            <?php
                if (!empty($_SESSION['error'])) {
                    echo 
                        '<div
                            style="color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 15px; border-radius: 4px;">' . $_SESSION['error'] . 
                        '</div>';
                    unset($_SESSION['error']); // Clear error after showing it once
                }
            ?>
            <div id="form-messages" class="form-messages" aria-live="polite"></div>

            <form id="login-form" class="auth-form" action="../controllers/loginController.php" method="POST">

                <div class="form-group">
                    <label for="email" class="form-label">Email address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input"
                        placeholder="you@example.com"
                        autocomplete="email"
                        required>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="password-field">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input"
                            autocomplete="current-password"
                            required>
                        <!-- type="button" so it does NOT submit the form -->
                        <button
                            type="button"
                            id="toggle-password"
                            class="password-toggle"
                            aria-controls="password"
                            aria-label="Show password">Show</button>
                    </div>
                </div>

                <button type="submit"  name="submit" class="btn btn--primary">Log in</button>
            </form>

            <p class="auth-switch">
                Don't have an account?
                <!-- I could still use a simple link like 'signup.php' but let's make this look professional-->
                <a href="signup.php">Create one</a>
            </p>
        </section>

    </main>

    <!-- Placed at the end so the form already exists when the script runs ... and to present unecessary errors -->
    <script src="../../public/assets/js/script.js"></script>
    <script src="../../public/assets/js/auth.js"></script>
</body>
</html>