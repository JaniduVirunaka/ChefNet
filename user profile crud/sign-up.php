<?php

//database connection

$host = "localhost";
$username = "root";
$password = "";
$database = "chefnet";

$conn = mysqli_connect($host, $username, $password, $database);

//check connection  

if(!$conn){
    die("connection faild :" .mysqli_connect_error());
}

?>
<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $first_name = $_POST['first-name'];
    $last_name = $_POST['last-name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO user_id (First_Name ,Last_Name, Email, Password)
            VALUES('$first_name', '$last_name', '$email', '$password')";

if(mysqli_query($conn, $sql)) {
    echo "<script>alert('Registration successful');</script>";
    // echo "<script>alert('Please enter User credentials to login here ');</script>";
    header("Location: Login_Page.php");
     
    exit();
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
}
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign-Up Page</title>
    <link rel="stylesheet" href="style\css\sign-up.css"> 
    <style>
        .signup-container{
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-image:url('style/images/Home page dish 3.jpg');
        }

    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <!-- Site logo on the left -->
            <div class="logo">
                <img src="style\images\Chef net logo transparant.png" alt="Site Logo">
            </div>
    
            <!-- Navigation links and Search bar -->
            <div class="nav-container">
                <!-- Navigation links -->
                <ul class="nav-links">
                    <li><a href="Homepage.php">Home</a></li>
                    <li><a href="#">My Recipes</a></li>
                    <li><a href="#">Articles</a></li>
                    <li><a href="sign-up.php">Register</a></li>
                    <li><a href="#">About Us</a></li>
                </ul>
    
                <!-- Search bar -->
                <div class="search">
                    <form action="##" method="get" class="search-form">
                    <input type="text"name="keywords" placeholder="Search Recipes" class="serch-input" >
                    <button type="Search" class="serch-button">Search</button>
                </form>
                </div>
            </div>
    
            <!-- Login and Sign Up buttons -->
            <div class="auth-buttons">
            <button onclick="window.location.href='Login_Page.php'" class="login-btn">Login</button>
            <button onclick="window.location.href='sign-up.php'" class="signup-btn">Sign Up</button>
            </div>
        </nav>
    </header>

<div class="signup-container">
    <form class="signup-form" action="sign-up.php" method="post">
        <h3>Sign Up</h3> <!-- Heading for the form -->

        <!-- Input field for last name -->
        <label for="last-name"><p>First Name:</p></label>
        <input type="text" id="last-name" name="first-name" placeholder="Enter your first name" required>

        <!-- Input field for full name -->
        <label for="full-name"><p>Last Name:</p></label>
        <input type="text" id="full-name" name="last-name" placeholder="Enter your last name" required>

        <!-- Input field for email -->
        <label for="email"><p>Email:</p></label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>

        <!-- Input field for password -->
        <label for="password"><p>Password:</p></label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <!-- Submit button to confirm sign-up -->
        <button type="submit">Confirm</button>
    </form>
</div>
<!-- Footer Section -->
<footer class="footer">
    <div class="footer-content">
        <!-- Left corner social media links -->
        <div class="footer-left">
            <p>Follow us on:</p>
            <div class="social-links">
                <a href="https://facebook.com" target="_blank">Facebook</a> |<br>
                <a href="https://instagram.com" target="_blank">Instagram</a> 
                |
                <a href="https://twitter.com" target="_blank">Twitter</a>
            </div>
        </div>

        <!-- Center section with additional links -->
        <div class="footer-center">
            <p>
                Explore |
                <a href="/about.html">About Us</a> |
                <a href="/contact.html">Contact</a>
            </p>
            <p>
                Services |
                <a href="/recipes.html">My Recipes</a> |
                <a href="/articles.html">Articles</a> |
                <a href="/register.html">Register</a>
            </p>
            <p>
                Support |
                <a href="/help.html">Help</a>
            </p>
        </div>

        <!-- Right section with logo and additional text -->
        <div class="footer-right">
            <img src="style\images\Chef net logo transparant.png" alt="Site Logo" width="60" height="60">
            <p><b>DO YOU NEED ANY SUPPORT?</b><br>For any inquiries, contact us at support@chefnet.com.</p>
        </div>
    </div>
    <hr class="hr-color">
    <!-- Footer Bottom Section (Copyright) -->
    <div class="footer-bottom">
        <p>&copy; 2024 ChefNet.com. All rights reserved. | Copyright 2022</p>
    </div>
</footer>

</body>
</html>
