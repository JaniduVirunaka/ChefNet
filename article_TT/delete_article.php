<?php
include '../user profile crud/Connection.php'; // Include the database connection file

// Check if article ID is provided in the URL
if (isset($_GET['id'])) {
    $article_id = $_GET['id'];

    // Delete article from the database
    $sql = "DELETE FROM articles WHERE article_id = $article_id";

    if (mysqli_query($conn, $sql)) {
        echo "Article deleted successfully.";
    } else {
        echo "Error deleting article: " . mysqli_error($conn);
    }
} else {
    echo "Article ID not provided.";
}

// Close connection
mysqli_close($conn);
?>
