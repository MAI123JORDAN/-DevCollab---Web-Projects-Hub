<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account – KeepNote</title>

    <!-- Same shared stylesheets as the login page -->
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
            <h1 class="auth-card__title">Welcome to KeepNote</h1>
            <p class="auth-card__subtitle">Create an account to start keeping your notes.</p>

            <!-- Display Sign Un Error Message -->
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

            <form action="../controllers/signupController.php" id="signup-form" class="auth-form"   method="POST" >

                <div class="form-group">
                    <label for="full-name" class="form-label">Full name</label>
                    <input
                        type="text"
                        id="full-name"
                        name="full_name"
                        class="form-input"
                        placeholder="Your full name"
                        autocomplete="name"
                        required>
                </div>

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
                            autocomplete="new-password"
                            minlength="8"
                            aria-describedby="password-hint"
                            required>
                        <!-- type="button" so it does NOT submit the form -->
                        <button
                            type="button"
                            class="password-toggle"
                            aria-controls="password"
                            aria-label="Show password">Show</button>
                    </div>
                    <p id="password-hint" class="form-hint">Use at least 8 characters.</p>
                </div>

                <div class="form-group">
                    <label for="confirm-password" class="form-label">Confirm password</label>
                    <div class="password-field">
                        <input
                            type="password"
                            id="confirm-password"
                            name="confirm_password"
                            class="form-input"
                            autocomplete="new-password"
                            required>
                        <button
                            type="button"
                            class="password-toggle"
                            aria-controls="confirm-password"
                            aria-label="Show confirmation password">Show</button>
                    </div>
                </div>

                <button name="submit" type="submit" class="btn btn--primary">Create account</button>
            </form>

            <p class="auth-switch">
                Already have an account?
                <a href="login.php">Log in</a>
            </p>
        </section>

    </main>

    <!-- JS files -->
    <script src="../../public/assets/js/script.js"></script>
    <script src="../../public/assets/js/auth.js"></script>
</body>
</html>