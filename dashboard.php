<?php

// Protect this page from users who are not logged in
include 'includes/auth.php';

// Connect to the database
include 'includes/db.php';

// Get the number of users
$user_result = $conn->query("SELECT COUNT(*) AS total FROM users");
$user_count = $user_result->fetch_assoc()["total"];

// Get the number of packages
$package_result = $conn->query("SELECT COUNT(*) AS total FROM packages");
$package_count = $package_result->fetch_assoc()["total"];

// Get the number of messages
$message_result = $conn->query("SELECT COUNT(*) AS total FROM messages");
$message_count = $message_result->fetch_assoc()["total"];

// Get the number of bookings
$booking_result = $conn->query("SELECT COUNT(*) AS total FROM bookings");
$booking_count = $booking_result->fetch_assoc()["total"];

include 'includes/header.php';

?>

<main>

    <!-- Dashboard heading -->
    <section class="dashboard-header">

        <div>
            <p class="section-label">ADMIN DASHBOARD</p>

            <h1>
                Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
            </h1>

            <p>
                Manage your Elegant Events Grenada website from here.
            </p>
        </div>

        <a href="logout.php" class="btn logout-button">
            Logout
        </a>

    </section>

    <!-- Dashboard statistics -->
    <section class="dashboard-section">

        <div class="dashboard-grid">

            <!-- Users -->
            <div class="dashboard-card">
                <div class="dashboard-icon">👤</div>

                <h2><?php echo $user_count; ?></h2>

                <p>Registered Users</p>
            </div>

            <!-- Packages -->
            <div class="dashboard-card">
                <div class="dashboard-icon">📦</div>

                <h2><?php echo $package_count; ?></h2>

                <p>Event Packages</p>
            </div>

            <!-- Messages -->
            <div class="dashboard-card">
                <div class="dashboard-icon">💬</div>

                <h2><?php echo $message_count; ?></h2>

                <p>Contact Messages</p>
            </div>

            <!-- Bookings -->
            <div class="dashboard-card">
                <div class="dashboard-icon">📅</div>

                <h2><?php echo $booking_count; ?></h2>

                <p>Bookings</p>
            </div>

        </div>

    </section>

    <!-- Dashboard actions -->
    <section class="dashboard-actions">

        <div class="section-heading">
            <p class="section-label">MANAGEMENT</p>

            <h2>Manage Your Website</h2>
        </div>

        <div class="action-grid">

            <a href="manage_packages.php" class="action-card">
                <span>📦</span>
                <h3>Manage Packages</h3>
                <p>Add, edit, and remove event packages.</p>
            </a>

            <a href="contact.php" class="action-card">
                <span>💬</span>
                <h3>Contact Form</h3>
                <p>View the contact form and send messages.</p>
            </a>

            <div class="action-card">
                <span>📅</span>
                <h3>Bookings</h3>
                <p>Manage customer event bookings.</p>
            </div>

        </div>

    </section>

</main>

<?php include 'includes/footer.php'; ?>