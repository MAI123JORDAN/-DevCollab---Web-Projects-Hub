<?php
    // teesting the loginController.php
    session_start();    
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="KeepNote - Organize your thoughts, ideas and notes in one place.">

    <title>Dashboard | KeepNote</title>

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="../../public/assets/css/style.css">

    <!-- Dashboard Stylesheet -->
    <link rel="stylesheet" href="../../public/assets/css/dashboard.css">
</head>

<body class="dashboard-page">

    <!-- Main Dashboard Layout -->
    <div class="dashboard">

        <!-- Sidebar / Navigation -->
        <aside class="sidebar">

            <!-- KeepNote Branding -->
            <div class="sidebar__brand">
                <a href="dashboard.php" class="sidebar__logo">
                    KeepNote
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="sidebar__nav" aria-label="Main navigation">

                <a 
                    href="dashboard.php"
                    class="sidebar__link sidebar__link--active"
                    aria-current="page">
                    Dashboard
                </a>

                <a href="notes.php" class="sidebar__link">
                    My Notes
                </a>

                <a href="archived.php" class="sidebar__link">
                    Archived
                </a>

            </nav>

        </aside>


        <!-- Main Dashboard Content -->
        <main class="dashboard__content">

            <!-- Dashboard Header -->
            <header class="dashboard__header">

                <!-- Heading and Welcome Message -->
                <div class="dashboard__intro">
                    <h1 class="dashboard__title">
                        Dashboard
                    </h1>

                    <p class="dashboard__welcome">
                        Welcome back! Ready to capture your ideas?
                    </p>
                </div>


                <!-- Search and Create Note Actions -->
                <div class="dashboard__actions">

                    <!-- Search Input (Visual Only) -->
                    <div class="dashboard__search">
                        <label for="note-search" class="visually-hidden">
                            Search your notes
                        </label>

                        <input
                            type="search"
                            id="note-search"
                            name="search"
                            placeholder="Search your notes..."
                            autocomplete="off"
                        >
                    </div>

                    <!-- Create Note Button -->
                    <button
                        type="button"
                        class="btn btn--primary"
                        id="create-note-btn">
                        + Create Note
                    </button>

                </div>

            </header>


            <!-- Notes Section -->
            <section class="notes-section" aria-labelledby="notes-heading">

                <div class="notes-section__header">
                    <h2 id="notes-heading" class="notes-section__title">
                        Your Notes
                    </h2>
                </div>


                <!-- Notes Container -->
                <div class="notes-container">

                    <!-- Placeholder Note Card 1 -->
                    <article class="note-card">
                        <h3 class="note-card__title">
                            Project Ideas
                        </h3>

                        <p class="note-card__preview">
                            Ideas for upcoming projects...
                        </p>
                    </article>


                    <!-- Placeholder Note Card 2 -->
                    <article class="note-card">
                        <h3 class="note-card__title">
                            Study Notes
                        </h3>

                        <p class="note-card__preview">
                            Important things to remember...
                        </p>
                    </article>

                </div>

            </section>

        </main>

    </div>


    <!-- JavaScript Files -->
    <script src="../../public/assets/js/script.js"></script>
    <script src="../../public/assets/js/dashboard.js"></script>

</body>
</html>
