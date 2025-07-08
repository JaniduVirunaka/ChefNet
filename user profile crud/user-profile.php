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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>

  <style>
    body{
        background-size: cover;
        background-image:url('style/images/Home page dish 3.jpg');
    }
    .container {
    max-width: 600px;
    margin: 50px auto;
    padding: 20px;
    background-color: antiquewhite;
    border: 1px solid #ddd;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    
    }
    .user-details {
     font-size: 1.5rem;
    font-weight: bold;
    color: black;
    text-align: center;
    margin-bottom: 20px;
    }

  .user-info {
    font-size:1.5rem;
    line-height: 1.6;
    color:black;
    border-top: 10px solid balck;
    padding-top: 10px;
    padding-left: 20px;
    }

 </style>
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

   
<?php
     include 'Connection.php';

        if(!$loggedinuser): ?>
        <!-- Login and Sign Up buttons -->
        <div class="auth-buttons">
            <form action="">
            <button onclick="window.location.href='Login_Page.php'" class="login-btn">Login</button>
            <button onclick="window.location.href='sign-up.php'" class="signup-btn">Sign Up</button>

            </form>
            
        </div>
        <?php else:?>
            <form action="" method="post">
            <button onclick="window.location.href='user-profile.php'" class="login-btn">EDIT PROFILE</button>
            <button class="signup-btn" name="logout">LOG OUT</button>

            </form>
        <div class="auth-buttons">
            
        </div>
        <?php endif;?>
    </nav>
    </header>

<main class="container">

<?php
    if ($loggedinuser) {
        $email = $_SESSION['email'];
        $sql = "SELECT * FROM user_id WHERE Email = '$email'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1)
         {
            $row = mysqli_fetch_assoc($result);
            $first_name = $row['First_Name'];
            $last_name = $row['Last_Name'];
            $email = $row['Email'];

            echo "<h1 class='userprifile-message'>USER PROFILE:$first_name $last_name</h1>";

            echo "<h2 class='user-details'>USER DETAILS</h2>";

            echo "<p>Email: $email</p>";
            echo "<p>First Name: $first_name</p>";
            echo "<p>Last Name: $last_name</p>";

            
            echo "<section class='sec1'>";
            echo "<form action='edit_profile.php' method='POST'>";
            echo "<input type='submit' class='button-sub' value='Edit'>";
            echo "</form>";
            echo "</section>";
            
            echo "<section class='sec1'>";
            echo "<form action='delete-profile.php' method='post'>";
            echo "<input type='submit' class='button-sub' value='Delete '>";
            echo "</form>";
            echo "</section>";
            
            
        } else {
            echo "User not found.";
        }
        

    } else {
        header("Location: login.php");
        exit();
    }

    mysqli_close($conn);
    ?>
</main>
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