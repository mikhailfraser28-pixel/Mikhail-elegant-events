<?php

// Connect to the database
include 'includes/db.php';

// Message shown to the user
$success_message = "";
$error_message = "";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get and clean form data
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $subject = trim($_POST["subject"]);
    $message = trim($_POST["message"]);

    // Check that all fields contain information
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {

        $error_message = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error_message = "Please enter a valid email address.";

    } else {

        // Prepared statement helps protect against SQL injection
        $stmt = $conn->prepare(
            "INSERT INTO messages (name, email, subject, message)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $name, $email, $subject, $message);

        // Save the message
        if ($stmt->execute()) {
            $success_message = "Your message has been sent successfully!";
        } else {
            $error_message = "Something went wrong. Please try again.";
        }

        $stmt->close();
    }
}

include 'includes/header.php';

?>

<main>

    <!-- Page heading -->
    <section class="page-hero">
        <div>
            <p class="section-label">CONTACT US</p>

            <h1>Let's Plan Your Event</h1>

            <p>
                Have an event in mind? Tell us what you are planning
                and our team will be happy to help.
            </p>
        </div>
    </section>

    <!-- Contact section -->
    <section class="contact-section">

        <div class="contact-grid">

            <!-- Contact information -->
            <div class="contact-info">

                <p class="section-label">GET IN TOUCH</p>

                <h2>We'd Love to Hear From You</h2>

                <p>
                    Whether you are planning a wedding, birthday,
                    graduation, corporate event, or private celebration,
                    send us a message and let us know how we can help.
                </p>

                <div class="contact-details">

                    <div class="contact-detail">
                        <div class="contact-icon">📍</div>

                        <div>
                            <h3>Location</h3>
                            <p>St. George's, Grenada</p>
                        </div>
                    </div>

                    <div class="contact-detail">
                        <div class="contact-icon">📧</div>

                        <div>
                            <h3>Email</h3>
                            <p>info@eleganteventsgd.com</p>
                        </div>
                    </div>

                    <div class="contact-detail">
                        <div class="contact-icon">📞</div>

                        <div>
                            <h3>Phone</h3>
                            <p>+1 (473) 555-0123</p>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Contact form -->
            <div class="contact-form-container">

                <h2>Send Us a Message</h2>

                <!-- Success message -->
                <?php if (!empty($success_message)): ?>
                    <div class="success-message">
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>

                <!-- Error message -->
                <?php if (!empty($error_message)): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <form id="contactForm" method="POST" action="contact.php">

                    <!-- Name -->
                    <div class="form-group">
                        <label for="name">Full Name</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter your full name"
                            required
                            maxlength="100"
                        >
                    </div>

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email Address</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email address"
                            required
                            maxlength="100"
                        >
                    </div>

                    <!-- Subject -->
                    <div class="form-group">
                        <label for="subject">Subject</label>

                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            placeholder="What is your event about?"
                            required
                            maxlength="150"
                        >
                    </div>

                    <!-- Message -->
                    <div class="form-group">
                        <label for="message">Message</label>

                        <textarea
                            id="message"
                            name="message"
                            rows="6"
                            placeholder="Tell us about your event..."
                            required
                            maxlength="1000"
                        ></textarea>
                    </div>

                    <!-- Submit button -->
                    <button type="submit" class="btn form-button">
                        Send Message
                    </button>

                </form>

            </div>

        </div>

    </section>

    <!-- Contact process -->
    <section class="contact-process">

        <div class="section-heading">
            <p class="section-label">HOW IT WORKS</p>
            <h2>Planning Your Event Is Simple</h2>
        </div>

        <div class="process-grid">

            <article class="process-card">
                <div class="process-number">1</div>

                <h3>Tell Us Your Ideas</h3>

                <p>
                    Send us information about your event,
                    date, and what you have in mind.
                </p>
            </article>

            <article class="process-card">
                <div class="process-number">2</div>

                <h3>Choose Your Package</h3>

                <p>
                    Select a package that fits your event
                    or ask us about a custom option.
                </p>
            </article>

            <article class="process-card">
                <div class="process-number">3</div>

                <h3>Enjoy Your Event</h3>

                <p>
                    We help organize the details so you
                    can focus on enjoying your special occasion.
                </p>
            </article>

        </div>

    </section>

</main>

<?php include 'includes/footer.php'; ?>