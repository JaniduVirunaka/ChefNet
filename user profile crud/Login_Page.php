<?php
// Database connection
include 'Connection.php';

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user_id WHERE Email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['email'] = $email;
        
        // Check if the user is admin
        if ($email == "admin@chefnet.com" && $password == "123456") {
            echo "<script>alert('Welcome Admin');</script>";
            header("Location: Admin_Page.php"); // Redirect to admin page
            exit();
        } else {
            echo "<script>alert('Login successful');</script>";
            header("Location: Homepage.php"); // Redirect to homepage for regular users
            exit();
        }
    } else {
        echo "<script>alert('Incorrect email or password');</script>";
        // Handle error or display message
    }
}
mysqli_close($conn);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <link rel="stylesheet" href="Login Page.css"> 

    <style>
        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: url('style/images/login page background.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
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

<div class="login-container">
    <form class="login-form" action="Login_Page.php" method="post">
        <h3>Log in</h3> <!-- Heading for the form -->
        <!-- Email input field -->
        <label for="email"><p>Email:<p></label>
        <input type="email" id="email" name="email" placeholder="Enter your email" required>

        <!-- Password input field -->
        <label for="password"><p>Password:</p></label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <!-- Log In button in the center of the form -->
        <button type="submit">Log In</button>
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