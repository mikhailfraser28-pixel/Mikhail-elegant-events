 <?php

// Protect this page
include 'includes/auth.php';

// Connect to database
include 'includes/db.php';

$error_message = "";
$success_message = "";

// Get the package ID from the URL
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: manage_packages.php");
    exit();
}

$id = intval($_GET["id"]);

/* ============================= */
/* UPDATE PACKAGE */
/* ============================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);
    $price = trim($_POST["price"]);

    if (empty($name) || empty($description) || empty($price)) {

        $error_message = "Please fill in all fields.";

    } elseif (!is_numeric($price) || $price < 0) {

        $error_message = "Please enter a valid price.";

    } else {

        $stmt = $conn->prepare(
            "UPDATE packages
             SET name = ?, description = ?, price = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "ssdi",
            $name,
            $description,
            $price,
            $id
        );

        if ($stmt->execute()) {

            $success_message = "Package updated successfully.";

        } else {

            $error_message = "Unable to update package.";
        }

        $stmt->close();
    }
}

/* ============================= */
/* GET PACKAGE INFORMATION */
/* ============================= */

$stmt = $conn->prepare(
    "SELECT * FROM packages WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    header("Location: manage_packages.php");
    exit();
}

$package = $result->fetch_assoc();

$stmt->close();

include 'includes/header.php';

?>

<main>

    <!-- Page heading -->
    <section class="page-hero">

        <div>

            <p class="section-label">PACKAGE MANAGEMENT</p>

            <h1>Edit Event Package</h1>

            <p>
                Update the information for this event package.
            </p>

        </div>

    </section>

    <!-- Edit form -->
    <section class="edit-section">

        <div class="edit-container">

            <?php if (!empty($success_message)): ?>

                <div class="success-message">
                    <?php echo htmlspecialchars($success_message); ?>
                </div>

            <?php endif; ?>

            <?php if (!empty($error_message)): ?>

                <div class="error-message">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>

            <?php endif; ?>

            <div class="edit-form">

                <h2>Edit Package</h2>

                <form method="POST" action="edit_package.php?id=<?php echo $id; ?>">

                    <!-- Package name -->
                    <div class="form-group">

                        <label for="name">Package Name</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="<?php echo htmlspecialchars($package["name"]); ?>"
                            required
                            maxlength="100"
                        >

                    </div>

                    <!-- Description -->
                    <div class="form-group">

                        <label for="description">Description</label>

                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            required
                        ><?php echo htmlspecialchars($package["description"]); ?></textarea>

                    </div>

                    <!-- Price -->
                    <div class="form-group">

                        <label for="price">Price</label>

                        <input
                            type="number"
                            id="price"
                            name="price"
                            value="<?php echo htmlspecialchars($package["price"]); ?>"
                            min="0"
                            step="0.01"
                            required
                        >

                    </div>

                    <button type="submit" class="btn">
                        Update Package
                    </button>

                    <a
                        href="manage_packages.php"
                        class="cancel-button"
                    >
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </section>

</main>

<?php include 'includes/footer.php'; ?>