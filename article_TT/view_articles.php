<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Articles</title>
    <link rel="stylesheet" href="styles\ViewArticles.css">
    <link rel="stylesheet" href="styles\ButtonStyle.css"> <!-- Link the button styles -->
    <script src="delete.js" defer></script>
    <script src="articledelete.js" defer></script> <!-- Include the articledelete.js script -->
</head>

<body>
    <div class="container">
        <h2>Articles List</h2>
        <!-- Add Article button -->
        <a href="add_article.php" class="add-article-button">Add Article</a>
        <div class="articles-list">
            <?php
            include '../user profile crud/Connection.php'; // Include the database connection file

            // Fetch articles from the database
            $sql = "SELECT * FROM articles";
            $result = mysqli_query($conn, $sql);

            // Check if there are any articles
            if (mysqli_num_rows($result) > 0) {
                // Output data of each row
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='article'>";
                    echo "<img src='" . $row["image_url"] . "' alt='Article Image'>";
                    echo "<div class='article-details'>";
                    echo "<h3>" . $row["article_name"] . "</h3>";
                    echo "<p><strong>Email:</strong> " . $row["email"] . "</p>";
                    echo "<p><strong>Details:</strong> " . $row["article_details"] . "</p>";
                    // Add Edit button with article ID as parameter
                    echo "<a href='update_article.php?id=" . $row["article_id"] . "' class='edit-button'>Edit</a>";
                    // Add Delete button with article ID as parameter
                    echo "<button onclick='deleteArticle(" . $row["article_id"] . ")' class='delete-button'>Delete</button>";
                    echo "</div>"; // end article-details
                    echo "</div>"; // end article
                }
            } else {
                echo "<p>No articles found.</p>";
            }

            // Close connection
            mysqli_close($conn);
            ?>
        </div> <!-- end articles-list -->
    </div> <!-- end container -->
</body>

</html>
