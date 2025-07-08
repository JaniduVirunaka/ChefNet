<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Recipes</title>
    <link rel="stylesheet" href="styles\ViewStyles.css">
    <link rel="stylesheet" href="styles\ButtonStyle.css"> <!-- Link the button styles -->
    <script src="delete.js" defer></script>
</head>

<body>
    <div class="container">
        <h2>Recipes List</h2>
        <!-- Add Recipe button -->
        <a href="add_recipe.php" class="add-recipe-button">Add Recipe</a>
        <div class="recipes-list">
            <?php
            include '../user profile crud/Connection.php'; // Include the database connection file

            // Fetch recipes from the database
            $sql = "SELECT * FROM recipes";
            $result = mysqli_query($conn, $sql);

            // Check if there are any recipes
            if (mysqli_num_rows($result) > 0) {
                // Output data of each row
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='recipe'>";
                    echo "<img src='" . $row["image_url"] . "' alt='Recipe Image'>";
                    echo "<div class='recipe-details'>";
                    echo "<h3>" . $row["recipe_title"] . "</h3>";
                    echo "<p><strong>Position:</strong> " . $row["position"] . "</p>";
                    echo "<p><strong>Category:</strong> " . $row["category"] . "</p>";
                    echo "<p><strong>Description:</strong> " . $row["recipe_description"] . "</p>";
                    // Add Edit button with recipe ID as parameter
                    echo "<a href='update_recipe.php?id=" . $row["recipe_id"] . "' class='edit-button'>Edit</a>";
                    // Add Delete button with recipe ID as parameter
                    echo "<button onclick='deleteRecipe(" . $row["recipe_id"] . ")' class='delete-button'>Delete</button>";
                    echo "</div>"; // end recipe-details
                    echo "</div>"; // end recipe
                }
            } else {
                echo "<p>No recipes found.</p>";
            }

            // Close connection
            mysqli_close($conn);
            ?>
        </div> <!-- end recipes-list -->
    </div> <!-- end container -->
</body>

</html>
