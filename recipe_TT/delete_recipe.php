<?php
include '../user profile crud/Connection.php'; // Include the database connection file

// Check if recipe ID is provided in the URL
if (isset($_GET['id'])) {
    $recipe_id = $_GET['id'];

    // Delete recipe from the database
    $sql = "DELETE FROM recipes WHERE recipe_id = $recipe_id";

    if (mysqli_query($conn, $sql)) {
        echo "Recipe deleted successfully.";
    } else {
        echo "Error deleting recipe: " . mysqli_error($conn);
    }
} else {
    echo "Recipe ID not provided.";
}

// Close connection
mysqli_close($conn);
?>
