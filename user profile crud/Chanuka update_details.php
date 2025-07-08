<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
include 'Connection.php';

// Retrieve new information from the form
$new_first_name = $_POST['first_name'];
$new_last_name = $_POST['last_name'];
$new_email = $_POST['email'];

$old_email = $_SESSION['email'];

// Check for duplicate email before updating
$sql_check = "SELECT * FROM user_id WHERE Email = '$new_email' AND Email != '$old_email'";
$result_check = mysqli_query($conn, $sql_check);

if (mysqli_num_rows($result_check) > 0) {
    echo "Email already in use by another user. Please choose a different email.";
    exit();
}

// Update user profile in the database
$sql_update = "UPDATE user_id SET First_Name = '$new_first_name', Last_Name = '$new_last_name', Email = '$new_email' WHERE Email = '$old_email'";

if (mysqli_query($conn, $sql_update)) {
    // Update session email if email was changed
    $_SESSION['email'] = $new_email;
    echo "Profile updated successfully.";
    header("Location: user-profile.php");
    exit();
} else {
    echo "Error updating profile: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
