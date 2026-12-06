<?php

// Start the session
session_start();

// Connect to the database
include 'includes/db.php';

$error_message = "";

// Check if the login form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Check that fields are not empty
    if (empty($email) || empty($password)) {

        $error_message = "Please enter your email and password.";

    } else {

        // Find the user by email
        $stmt = $conn->prepare(
            "SELECT id, name, email, password FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        // Check if the account exists
        if ($result->num_rows == 1) {

            $user = $result->fetch_assoc();

            // Check the password
            if (password_verify($password, $user["password"])) {

                // Store user information in the session
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["name"];
                $_SESSION["user_email"] = $user["email"];

                // Send user to dashboard
                header("Location: dashboard.php");
                exit();

            } else {

                $error_message = "Incorrect email or password.";
            }

        } else {

            $error_message = "Incorrect email or password.";
        }

        $stmt->close();
    }
}

include 'includes/header.php';

?>

<main>

    <!-- Login section -->
    <section class="login-section">

        <div class="login-container">

            <div class="login-heading">

                <p class="section-label">ACCOUNT LOGIN</p>

                <h1>Welcome Back</h1>

                <p>
                    Log in to access your Elegant Events account.
                </p>

            </div>

            <!-- Error message -->
            <?php if (!empty($error_message)): ?>

                <div class="error-message">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>

            <?php endif; ?>

            <!-- Login form -->
            <form method="POST" action="login.php">

                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                </div>

                <button type="submit" class="btn form-button">
                    Login
                </button>

            </form>

        </div>

    </section>

</main>

<?php include 'includes/footer.php'; ?>