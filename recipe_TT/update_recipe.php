<?php
include '../user profile crud/Connection.php'; // Include the database connection file

// Check if recipe ID is provided in the URL
if (isset($_GET['id'])) {
    $recipe_id = $_GET['id'];

    // Fetch recipe details from the database based on recipe ID
    $sql_fetch = "SELECT * FROM recipes WHERE recipe_id = $recipe_id";
    $result_fetch = mysqli_query($conn, $sql_fetch);

    // Check if recipe exists
    if (mysqli_num_rows($result_fetch) > 0) {
        $recipe = mysqli_fetch_assoc($result_fetch);

        // Initialize the update query variable
        $sql_update = "";

        // Check if the form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $recipe_title = $_POST['recipe_title'];
            $position = $_POST['position'];
            $category = $_POST['category'];
            $recipe_description = $_POST['recipe_description'];

            // Check if a new image is uploaded
            if ($_FILES['image']['size'] > 0) {
                $target_dir = "";
                $target_file = $target_dir . basename($_FILES["image"]["name"]);
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    // Update query with image URL
                    $sql_update = "UPDATE recipes SET recipe_title='$recipe_title', position='$position', category='$category', recipe_description='$recipe_description', image_url='$target_file' WHERE recipe_id=$recipe_id";
                } else {
                    echo "Sorry, there was an error uploading your file.";
                }
            } else {
                // Update query without image URL
                $sql_update = "UPDATE recipes SET recipe_title='$recipe_title', position='$position', category='$category', recipe_description='$recipe_description' WHERE recipe_id=$recipe_id";
            }

            // Execute the update query if not empty
            if (!empty($sql_update)) {
                if (mysqli_query($conn, $sql_update)) {
                    header("Location: view_recipe.php");
                    exit();
                } else {
                    echo "Error updating record: " . mysqli_error($conn);
                }
            }
        }
?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Edit Recipe</title>
            <link rel="stylesheet" href="styles\Updatestyles.css">
        </head>
        <body>
            <div class="container">
                <h2>Edit Recipe</h2>
                <form method="post" action="update_recipe.php?id=<?php echo $recipe_id; ?>" enctype="multipart/form-data">
                    <input type="hidden" name="recipe_id" value="<?php echo $recipe_id; ?>"> <!-- Hidden input field to store recipe ID -->
                    <label for="recipe_title">Recipe Title:</label><br>
                    <input type="text" id="recipe_title" name="recipe_title" value="<?php echo $recipe['recipe_title']; ?>"><br><br>

                    <label for="position">Position:</label><br>
                    <select id="position" name="position">
                        <option value="Chef" <?php if($recipe['position'] == 'Chef') echo 'selected'; ?>>Chef</option>
                        <option value="Registered User" <?php if($recipe['position'] == 'Registered User') echo 'selected'; ?>>Registered User</option>
                    </select><br><br>

                    <label for="category">Category:</label><br>
                    <select id="category" name="category">
                        <option value="Chinese" <?php if($recipe['category'] == 'Chinese') echo 'selected'; ?>>Chinese</option>
                        <option value="Indian" <?php if($recipe['category'] == 'Indian') echo 'selected'; ?>>Indian</option>
                        <option value="Sri Lankan" <?php if($recipe['category'] == 'Sri Lankan') echo 'selected'; ?>>Sri Lankan</option>
                        <!-- Add more options as needed -->
                    </select><br><br>

                    <label for="recipe_description">Recipe Description:</label><br>
                    <textarea id="recipe_description" name="recipe_description"><?php echo $recipe['recipe_description']; ?></textarea><br><br>

                    <label for="image">Recipe Image:</label><br>
                    <input type="file" name="image" id="image"><br><br>

                    <input type="submit" name="submit" value="Update">
                </form>
            </div>
        </body>
        <script>
            function deleteRecipe(recipe_id) {
    if (confirm("Are you sure you want to delete this recipe?")) {
        // Send an AJAX request to delete the recipe
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                // Display the response message
                alert(this.responseText);
                // Remove the recipe from the DOM
                var recipeElement = document.getElementById("recipe_" + recipe_id);
                if (recipeElement) {
                    recipeElement.remove();
                }
            }
        };
        xhttp.open("GET", "delete_recipe.php?id=" + recipe_id, true);
        xhttp.send();
    }
}

        </script>
        </html>
<?php
    } else {
        echo "Recipe not found.";
    }
} else {
    echo "Recipe ID not provided.";
}
?>
