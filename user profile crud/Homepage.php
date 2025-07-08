<?php
session_start();

// user loging chaked in php
$loggedinuser =isset($_SESSION['email']);

if(isset($_POST['logout'])){
    session_destroy();
    header("Location: Homepage.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ChefNet Homepage</title>
    <link rel="stylesheet" href="Home page.css"> 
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
                <li><a href="../recipe_TT/view_only_recipe.php">Recipes</a></li>
                <li><a href="../article_TT/view_only_article.php">Articles</a></li>
                <li><a href="../News_TT/view_only_news.php">News</a></li>
                <li><a href="about us.html">About Us</a></li>
            </ul>

            <!-- Search bar -->
            <div class="search">
                <form action="##" method="get" class="search-form">
                <input type="text"name="keywords" placeholder="Search Recipes" class="serch-input" >
                <button type="Search" class="serch-button">Search</button>
            </form>
            </div>
        </div>

        

        <?php
        if(!$loggedinuser): ?>
        <!-- Login and Sign Up buttons -->
        <div class="auth-buttons">
            
            <button onclick="window.location.href='Login_Page.php'" class="login-btn">Login</button>
            <button onclick="window.location.href='sign-up.php'" class="signup-btn">Sign Up</button>

            
            
        </div>
        <?php else:?>
            <form action="" method="post">
            <button type="button" name="logout" onclick="window.location.href='user-profile.php'" class="login-btn">EDIT PROFILE</button>
            <button class="signup-btn" name="logout">LOG OUT</button>

            </form>
        <div class="auth-buttons">
            
        </div>
        <?php endif;?>
    </nav>
</header>

<section class="hero">
    <!-- Content within the hero section -->
    <div class="hero-content">
        <h1>Welcome to Our Site</h1>
        <p>Your search for amazing recipes starts here!</p>

        <!-- Search box -->
        <div class="search-box">
            <input type="text" placeholder="Search Category"/>
            <button type="button">Search</button>
        </div>
    </div>
    <script>
        var images = ['style/images/Home page dish 3.jpg', 'style/images/Home page dish 2.jpg', 'style/images/Home page dish photo.jpg']; 
        var currentIndex = 0;
        var hero = document.querySelector('.hero');

        function changeHeroBackground() {
            hero.style.backgroundImage = 'url("' + images[currentIndex] + '")';
            currentIndex = (currentIndex + 1) % images.length;
        }

        // Change background every 3 seconds 
        setInterval(changeHeroBackground, 3000);
    </script>
</section>

<div class="container2">
    <section class="middle">

            <div class="text-section">
                <h2>Sri Lankan Cuisine</h2>
                <img src="style\images\sri lankan cuisine new.png" alt="Sri lankan cussine" class="image-middle2" >
                <p class="middle-p">
                    Sri Lankan cuisine is a spicy and aromatic blend of flavors, with popular dishes like rice and curry, hoppers, and kottu roti. Its use of bold spices and fresh ingredients creates a unique and unforgettable culinary experience.</p>
            </div>
            <div class="text-section">
                <h2>Indian Cuisine</h2>
                <img src="style\images\indian cussine.jpg" alt="Indian Cuisine" class="image-middle2">
                <p class="middle-p">Indian cuisine is a vibrant mix of aromatic spices, rich curries, and diverse dishes, from creamy butter chicken to savory samosas. Its variety and depth make it a beloved culinary experience worldwide</p>
            </div>
            <div class="text-section">
                <h2>Chinese Cuisine</h2>
                <img src="style\images\chinese logo new.png" alt="Chinese Cuisine" class="image-middle2">
                <p class="middle-p">Chinese cuisine is a rich mosaic of flavors, from the fiery heat of Sichuan to the delicate tastes of Cantonese dim sum. With a focus on fresh ingredients and varied cooking techniques, it's a true feast for the senses</p>
            </div>

</section>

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
                <a href="about us.html">About Us</a> |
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

</body>
</html>