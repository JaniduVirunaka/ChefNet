<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    include '../user profile crud/Connection.php'; // Include the database connection file

    $article_name = $_POST['article_name'];
    $email = $_POST['email'];
    $article_details = $_POST['article_details'];

    // Image Upload
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    if (isset($_POST["submit"])) {
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            echo "File is an image - " . $check["mime"] . ".<br>";
            $uploadOk = 1;
        } else {
            echo "File is not an image.<br>";
            $uploadOk = 0;
        }
    }

    // Check if file already exists
    if (file_exists($target_file)) {
        echo "Sorry, file already exists.<br>";
        $uploadOk = 0;
    }

    // Check file size
    if ($_FILES["image"]["size"] > 500000) {
        echo "Sorry, your file is too large.<br>";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
        && $imageFileType != "gif") {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.<br>";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.<br>";
        // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            echo "The file " . basename($_FILES["image"]["name"]) . " has been uploaded.<br>";
            echo "Image Path: " . $target_file; // Display the image path
        } else {
            echo "Sorry, there was an error uploading your file.<br>";
        }
    }

    // Insert query
    $sql = "INSERT INTO articles (article_name, email, article_details, image_url) VALUES ('$article_name', '$email', '$article_details', '$target_file')";

    if (mysqli_query($conn, $sql)) {
        // Redirect back to the page to display added record
        header("Location: view_articles.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close connection
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Article</title>
    <link rel="stylesheet" href="styles/Addstyles.css">
</head>

<body>
    <div class="container">
        <h2>Add New Article</h2>
        <form method="post" action="" enctype="multipart/form-data">
            <label for="article_name">Article Name:</label><br>
            <input type="text" id="article_name" name="article_name"><br><br>

            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email"><br><br>

            <label for="article_details">Article Details:</label><br>
            <textarea id="article_details" name="article_details"></textarea><br><br>

            <label for="image">Article Image:</label><br>
            <input type="file" name="image" id="image"><br><br>

            <input type="submit" name="submit" value="Submit">
            <p id="error-message" class="error-message"></p>
        </form>
    </div>
</body>

</html>
