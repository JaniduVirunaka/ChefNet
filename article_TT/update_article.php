<?php
include '../user profile crud/Connection.php'; // Include the database connection file

// Check if article ID is provided in the URL
if (isset($_GET['id'])) {
    $article_id = $_GET['id'];

    // Fetch article details from the database based on article ID
    $sql_fetch = "SELECT * FROM articles WHERE article_id = $article_id";
    $result_fetch = mysqli_query($conn, $sql_fetch);

    // Check if article exists
    if (mysqli_num_rows($result_fetch) > 0) {
        $article = mysqli_fetch_assoc($result_fetch);

        // Initialize the update query variable
        $sql_update = "";

        // Check if the form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $article_name = $_POST['article_name'];
            $email = $_POST['email'];
            $article_details = $_POST['article_details'];

            // Check if a new image is uploaded
            if ($_FILES['image']['size'] > 0) {
                $target_dir = "uploads/";
                $target_file = $target_dir . basename($_FILES["image"]["name"]);
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    // Update query with image URL
                    $sql_update = "UPDATE articles SET article_name='$article_name', email='$email', article_details='$article_details', image_url='$target_file' WHERE article_id=$article_id";
                } else {
                    echo "Sorry, there was an error uploading your file.";
                }
            } else {
                // Update query without image URL
                $sql_update = "UPDATE articles SET article_name='$article_name', email='$email', article_details='$article_details' WHERE article_id=$article_id";
            }

            // Execute the update query if not empty
            if (!empty($sql_update)) {
                if (mysqli_query($conn, $sql_update)) {
                    header("Location: view_articles.php");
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
            <title>Edit Article</title>
            <link rel="stylesheet" href="styles\Updatestyles.css">
        </head>
        <body>
            <div class="container">
                <h2>Edit Article</h2>
                <form method="post" action="update_article.php?id=<?php echo $article_id; ?>" enctype="multipart/form-data">
                    <input type="hidden" name="article_id" value="<?php echo $article_id; ?>"> <!-- Hidden input field to store article ID -->
                    <label for="article_name">Article Name:</label><br>
                    <input type="text" id="article_name" name="article_name" value="<?php echo $article['article_name']; ?>"><br><br>

                    <label for="email">Email:</label><br>
                    <input type="email" id="email" name="email" value="<?php echo $article['email']; ?>"><br><br>

                    <label for="article_details">Article Details:</label><br>
                    <textarea id="article_details" name="article_details"><?php echo $article['article_details']; ?></textarea><br><br>

                    <label for="image">Article Image:</label><br>
                    <input type="file" name="image" id="image"><br><br>

                    <input type="submit" name="submit" value="Update">
                </form>
            </div>
        </body>
        </html>
<?php
    } else {
        echo "Article not found.";
    }
} else {
    echo "Article ID not provided.";
}
?>
