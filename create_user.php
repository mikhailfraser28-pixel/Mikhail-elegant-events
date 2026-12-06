<?php

// Connect to the database
include 'includes/db.php';

// Account information
$name = "Admin";
$email = "admin@eleganteventsgd.com";
$password = "Admin123!";

// Hash the password before storing it
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert the account into the database
$stmt = $conn->prepare(
    "INSERT INTO users (name, email, password)
     VALUES (?, ?, ?)"
);

$stmt->bind_param("sss", $name, $email, $hashed_password);

if ($stmt->execute()) {

    echo "User account created successfully.";

} else {

    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>