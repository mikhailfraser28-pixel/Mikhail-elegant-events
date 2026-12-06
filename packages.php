<?php

// Connect to the database
include 'includes/db.php';

include 'includes/header.php';

?>

<main>

    <!-- Page heading -->
    <section class="page-hero">
        <div>
            <p class="section-label">OUR PACKAGES</p>

            <h1>Choose the Right Package</h1>

            <p>
                We offer flexible event packages designed to make
                planning your special occasion easier.
            </p>
        </div>
    </section>

    <!-- Packages -->
    <section class="packages-section">

        <div class="section-heading">
            <p class="section-label">EVENT PACKAGES</p>
            <h2>Our Packages</h2>
        </div>

        <div class="package-grid">

            <?php

            // Get all packages from the database
            $result = $conn->query(
                "SELECT * FROM packages ORDER BY price ASC"
            );

            // Display each package
            while ($package = $result->fetch_assoc()):

            ?>

                <article class="package-card">

                    <h3>
                        <?php echo htmlspecialchars($package["name"]); ?>
                    </h3>

                    <p class="package-price">
                        $<?php echo number_format($package["price"], 2); ?>
                    </p>

                    <p>
                        <?php echo htmlspecialchars($package["description"]); ?>
                    </p>

                    <a href="contact.php" class="btn">
                        Choose Package
                    </a>

                </article>

            <?php endwhile; ?>

        </div>

    </section>

    <!-- Call to action -->
    <section class="packages-cta">

        <h2>Need Something Different?</h2>

        <p>
            Contact us if you need a custom event package.
        </p>

        <a href="contact.php" class="btn">
            Contact Us
        </a>

    </section>

</main>

<?php include 'includes/footer.php'; ?>