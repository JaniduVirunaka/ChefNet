<?php
include '../user profile crud/Connection.php'; // Include the database connection file

// Check if news ID is provided in the URL
if (isset($_GET['id'])) {
    $news_id = $_GET['id'];

    // Fetch news details from the database based on news ID
    $sql_fetch = "SELECT * FROM news WHERE news_id = $news_id";
    $result_fetch = mysqli_query($conn, $sql_fetch);

    // Check if news exists
    if (mysqli_num_rows($result_fetch) > 0) {
        $news = mysqli_fetch_assoc($result_fetch);

        // Initialize the update query variable
        $sql_update = "";

        // Check if the form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $title = $_POST['title'];
            $description = $_POST['description'];
            $date = $_POST['date'];

            // Check if a new image is uploaded
            if ($_FILES['image']['size'] > 0) {
                $target_dir = "uploads/";
                $target_file = $target_dir . basename($_FILES["image"]["name"]);
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    // Update query with image URL
                    $sql_update = "UPDATE news SET title='$title', description='$description', date='$date', image_url='$target_file' WHERE news_id=$news_id";
                } else {
                    echo "Sorry, there was an error uploading your file.";
                }
            } else {
                // Update query without image URL
                $sql_update = "UPDATE news SET title='$title', description='$description', date='$date' WHERE news_id=$news_id";
            }

            // Execute the update query if not empty
            if (!empty($sql_update)) {
                if (mysqli_query($conn, $sql_update)) {
                    header("Location: view_news.php");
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
            <title>Edit News</title>
            <link rel="stylesheet" href="styles\Updatestyles.css">
        </head>
        <body>
            <div class="container">
                <h2>Edit News</h2>
                <form method="post" action="update_news.php?id=<?php echo $news_id; ?>" enctype="multipart/form-data">
                    <input type="hidden" name="news_id" value="<?php echo $news_id; ?>"> <!-- Hidden input field to store news ID -->
                    <label for="title">Title:</label><br>
                    <input type="text" id="title" name="title" value="<?php echo $news['title']; ?>"><br><br>

                    <label for="description">Description:</label><br>
                    <textarea id="description" name="description"><?php echo $news['description']; ?></textarea><br><br>

                    <label for="date">Date:</label><br>
                    <input type="date" id="date" name="date" value="<?php echo $news['date']; ?>"><br><br>

                    <label for="image">Image:</label><br>
                    <input type="file" name="image" id="image"><br><br>

                    <input type="submit" name="submit" value="Update">
                </form>
            </div>
        </body>
        </html>
<?php
    } else {
        echo "News not found.";
    }
} else {
    echo "News ID not provided.";
}
?>
