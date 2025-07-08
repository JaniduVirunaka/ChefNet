<?php
include '../user profile crud/Connection.php'; // Include the database connection file

// Check if news ID is provided in the URL
if (isset($_GET['id'])) {
    $news_id = $_GET['id'];

    // Delete news from the database
    $sql = "DELETE FROM news WHERE news_id = $news_id";

    if (mysqli_query($conn, $sql)) {
        echo "News deleted successfully.";
    } else {
        echo "Error deleting news: " . mysqli_error($conn);
    }
} else {
    echo "News ID not provided.";
}

// Close connection
mysqli_close($conn);
?>
