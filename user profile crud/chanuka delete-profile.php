<?php
session_start();

// Ensure the user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

include 'Connection.php';

$email = $_SESSION['email'];

// Delete user from the database
$sql = "DELETE FROM user_id WHERE Email = '$email'";

if (mysqli_query($conn, $sql)) {
    // Destroy the session and redirect to the homepage after deleting the user
    session_destroy();
    header("Location: Homepage.php");
    exit();
} else {
    echo "Error deleting profile: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
