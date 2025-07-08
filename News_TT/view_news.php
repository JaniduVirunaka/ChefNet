<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View News Articles</title>
    <link rel="stylesheet" href="styles\Viewnews.css">
    <link rel="stylesheet" href="styles\ButtonStyle.css"> <!-- Link the button styles -->
    <script src="delete.js" defer></script>
    <script src="news_delete.js" defer></script> <!-- Include the news_delete.js script -->
</head>

<body>
    <div class="container">
        <h2>News Articles List</h2>
        <!-- Add News Article button -->
        <a href="add_news.php" class="add-article-button">Add News Article</a>
        <div class="articles-list">
            <?php
            include '../user profile crud/Connection.php'; // Include the database connection file

            // Fetch news articles from the database
            $sql = "SELECT * FROM news";
            $result = mysqli_query($conn, $sql);

            // Check if there are any news articles
            if (mysqli_num_rows($result) > 0) {
                // Output data of each row
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='article'>";
                    echo "<img src='" . $row["image_url"] . "' alt='Article Image'>";
                    echo "<div class='article-details'>";
                    echo "<h3>" . $row["title"] . "</h3>";
                    echo "<p><strong>Date:</strong> " . $row["date"] . "</p>";
                    echo "<p><strong>Description:</strong> " . $row["description"] . "</p>";
                    // Add Edit button with news ID as parameter
                    echo "<a href='update_news.php?id=" . $row["news_id"] . "' class='edit-button'>Edit</a>";
                    // Add Delete button with news ID as parameter
                    echo "<button onclick='deleteNews(" . $row["news_id"] . ")' class='delete-button'>Delete</button>";
                    echo "</div>"; // end article-details
                    echo "</div>"; // end article
                }
            } else {
                echo "<p>No news articles found.</p>";
            }

            // Close connection
            mysqli_close($conn);
            ?>
        </div> <!-- end articles-list -->
    </div> <!-- end container -->
</body>

</html>
