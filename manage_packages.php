<?php

// Protect this page
include 'includes/auth.php';

// Connect to database
include 'includes/db.php';

$success_message = "";
$error_message = "";

/* ============================= */
/* ADD PACKAGE */
/* ============================= */

if (isset($_POST["add_package"])) {

    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);
    $price = trim($_POST["price"]);

    if (empty($name) || empty($description) || empty($price)) {

        $error_message = "Please fill in all fields.";

    } elseif (!is_numeric($price) || $price < 0) {

        $error_message = "Please enter a valid price.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO packages (name, description, price)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("ssd", $name, $description, $price);

        if ($stmt->execute()) {
            $success_message = "Package added successfully.";
        } else {
            $error_message = "Unable to add package.";
        }

        $stmt->close();
    }
}

/* ============================= */
/* DELETE PACKAGE */
/* ============================= */

if (isset($_GET["delete"])) {

    $id = intval($_GET["delete"]);

    $stmt = $conn->prepare(
        "DELETE FROM packages WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $success_message = "Package deleted successfully.";
    } else {
        $error_message = "Unable to delete package.";
    }

    $stmt->close();
}

/* ============================= */
/* GET ALL PACKAGES */
/* ============================= */

$result = $conn->query(
    "SELECT * FROM packages ORDER BY id DESC"
);

include 'includes/header.php';

?>

<main>

    <!-- Page heading -->
    <section class="page-hero">

        <div>

            <p class="section-label">PACKAGE MANAGEMENT</p>

            <h1>Manage Event Packages</h1>

            <p>
                Add and manage the packages offered by Elegant Events Grenada.
            </p>

        </div>

    </section>

    <!-- Package management -->
    <section class="manage-section">

        <div class="manage-container">

            <!-- Messages -->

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


            <!-- Add package form -->

            <div class="manage-form">

                <h2>Add New Package</h2>

                <form method="POST" action="manage_packages.php">

                    <div class="form-group">

                        <label for="name">Package Name</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Example: Essential Package"
                            required
                            maxlength="100"
                        >

                    </div>

                    <div class="form-group">

                        <label for="description">Description</label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="Describe what is included..."
                            required
                        ></textarea>

                    </div>

                    <div class="form-group">

                        <label for="price">Price</label>

                        <input
                            type="number"
                            id="price"
                            name="price"
                            placeholder="500"
                            min="0"
                            step="0.01"
                            required
                        >

                    </div>

                    <button
                        type="submit"
                        name="add_package"
                        class="btn"
                    >
                        Add Package
                    </button>

                </form>

            </div>


            <!-- Existing packages -->

            <div class="package-management">

                <h2>Existing Packages</h2>

                <?php if ($result->num_rows > 0): ?>

                    <div class="management-table">

                        <table>

                            <thead>

                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Actions</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php while ($package = $result->fetch_assoc()): ?>

                                    <tr>

                                        <td>
                                            <?php echo $package["id"]; ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($package["name"]); ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($package["description"]); ?>
                                        </td>

                                        <td>
                                            $<?php echo number_format($package["price"], 2); ?>
                                        </td>

                                        <td>

                                            <a
                                                href="edit_package.php?id=<?php echo $package["id"]; ?>"
                                                class="table-button"
                                            >
                                                Edit
                                            </a>

                                            <a
                                                href="manage_packages.php?delete=<?php echo $package["id"]; ?>"
                                                class="table-button delete-button"
                                                onclick="return confirm('Are you sure you want to delete this package?');"
                                            >
                                                Delete
                                            </a>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            </tbody>

                        </table>

                    </div>

                <?php else: ?>

                    <p class="empty-message">
                        No packages have been added yet.
                    </p>

                <?php endif; ?>

            </div>

        </div>

    </section>

</main>

<?php include 'includes/footer.php'; ?>