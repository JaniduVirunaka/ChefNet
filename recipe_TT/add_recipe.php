<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    include '../user profile crud/Connection.php'; // Include the database connection file
    

    $recipe_title = $_POST['recipe_title'];
    $position = $_POST['position'];
    $category = $_POST['category'];
    $recipe_description = $_POST['recipe_description'];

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
    $sql = "INSERT INTO recipes (recipe_title, position, category, recipe_description, image_url) VALUES ('$recipe_title', '$position', '$category', '$recipe_description', '$target_file')";

    if (mysqli_query($conn, $sql)) {
        // Redirect back to the page to display added record
        header("Location: view_recipe.php");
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
    <title>Add Recipe</title>
    <link rel="stylesheet" href="styles/Addstyles.css">
</head>

<body>
    <div class="container">
        <h2>Add New Recipe</h2>
        <form method="post" action="" enctype="multipart/form-data">
            <label for="recipe_title">Recipe Title:</label><br>
            <input type="text" id="recipe_title" name="recipe_title"><br><br>
            
            <label for="position">Position (Chef or Registered User):</label><br>
            <select id="position" name="position">
                <option value="Chef">Chef</option>
                <option value="Registered User">Registered User</option>
            </select><br><br>

            <label for="category">Category (Chinese, Indian, Sri Lankan, etc.):</label><br>
            <select id="category" name="category">
                <option value="Chinese">Chinese</option>
                <option value="Indian">Indian</option>
                <option value="Sri Lankan">Sri Lankan</option>
            </select><br><br>

            <label for="recipe_description">Recipe Description:</label><br>
            <textarea id="recipe_description" name="recipe_description"></textarea><br><br>
            
            <label for="image">Recipe Image:</label><br>
            <input type="file" name="image" id="image"><br><br>
            
            <input type="submit" name="submit" value="Submit">
            <p id="error-message" class="error-message"></p>
        </form>
    </div>
</body>

</html>

