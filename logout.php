<?php

// Start the session
session_start();

// Remove all session information
session_unset();

// Destroy the session
session_destroy();

// Send the user back to the login page
header("Location: login.php");
exit();

?>