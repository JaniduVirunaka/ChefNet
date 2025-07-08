
<?php

//database connection

include 'config.php';
?>
<?php

<?php  
 //Database connectivity  
 $con=mysqli_connect("localhost","root","","chefnet"); 
 $sql=mysqli_query($con,"SELECT * FROM addrecipe");
 
 ?>



<header>
     <!--link with css file-->
     <link rel="stylesheet" href="header.css">

    <nav class="navbar">
        <!-- Site logo on the left -->
        <div class="logo">
            <img src="C:\Users\PCSM\Desktop\header and footer\logo\logo1.png" alt="Site Logo">
        </div>

        <!-- Navigation links and Search bar -->
        <div class="nav-container">
            <!-- Navigation links -->
            <ul class="nav-links">
                <li><a href="Home Page.html">Home</a></li>
                <li><a href="#">My Recipes</a></li>
                <li><a href="#">Articles</a></li>
                <li><a href="Sign-Up Page.html">Register</a></li>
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
            <button onclick="window.location.href='Login Page.html'" class="login-btn">Login</button>
            <button onclick="window.location.href='Sign-Up Page.html'" class="signup-btn">Sign Up</button>
        </div>
    </nav>
</header>


<html>
    <head>
    <link rel="stylesheet" href="addrecipedatabase.css">
</head>
<body>
     <fieldset>
        <legend><b>Recipe info</b></legend>
           <!-- Container for the entire webpage content -->
    <div class="container">

<!-- Section for adding a new recipe -->
<div class="recipe-form">

    <!-- Subheading for adding recipe -->
    <h2>Add Recipe</h2>

    <!-- Form for adding new recipe -->
    <form id="recipe-form" method="post" action="addrecipe.php">

         <!-- Input field for user name -->
         <label for="user-name">User Name:</label>
         <input type="text" id="user-name" name="user-name" required><br>

         <!-- Dropdown menu for selecting user position -->
         <label for="position">Position:</label>
         <select id="position" name="position" required>
             <option value="Chef">Chef</option>
             <option value="Registered User">Registered User</option>
         </select><br><br>

         <!-- Input field for category -->
         <label for="category">Category:</label>
         <input type="text" id="category" name="category" required>

        <!-- Input field for recipe name -->
        <label for="recipe-name">Recipe Name:</label>
        <input type="text" id="recipe-name" name="recipe-name" required>

        <!-- Text area for adding recipe details -->
        <label for="add-recipe">Add Recipe:</label>
        <textarea id="add-recipe" name="add-recipe" rows="4" required></textarea><br>

        <!-- Text area for listing ingredients -->
        <label for="ingredients">Ingredients:</label>
        <textarea id="ingredients" name="ingredients" rows="4" required></textarea><br><br>

        <!-- Submit button for submitting the form -->
        <input type="submit" value="Submit">

         <!-- Submit button for submitting the form -->
         <input type="reset" value="reset">

    </form>
</div>
</div>
     </fieldset>
</body>
</html>  




    <script>
        document.getElementById('recipe-form').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent default form submission

            // Retrieve form data
            var userName = document.getElementById('user-name').value;
            var position = document.getElementById('position').value;
            var category = document.getElementById('category').value;
            var recipeName = document.getElementById('recipe-name').value;
            var addRecipe = document.getElementById('add-recipe').value;
            var ingredients = document.getElementById('ingredients').value;

            // Confirm before submission
            if (confirm("Are you sure you want to submit the recipe?")) {
                // Alert with submitted data
                alert("Recipe submitted!\n\nUser Name: " + userName + "\nPosition: " + position + "\nCategory: " + category + "\nRecipe Name: " + recipeName + "\nAdd Recipe: " + addRecipe + "\nIngredients: " + ingredients);

                // Reset form fields
                document.getElementById('user-name').value = '';
                document.getElementById('position').value = 'Chef';
                document.getElementById('category').value = '';
                document.getElementById('recipe-name').value = '';
                document.getElementById('add-recipe').value = '';
                document.getElementById('ingredients').value = '';
            }
        });
    </script>


    


<!-- Footer Section -->
<footer class="footer">

    <!--link with css file-->
    <link rel="stylesheet" href="footer.css">
    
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
            <img src="C:\Users\PCSM\Desktop\header and footer\logo\logo.jpg" alt="Site Logo" width="60" height="60">
            <p><b>DO YOU NEED ANY SUPPORT?</b><br>For any inquiries, contact us at support@chefnet.com.</p>
        </div>
    </div>
    <hr class="hr-color">
    <!-- Footer Bottom Section (Copyright) -->
    <div class="footer-bottom">
        <p>&copy; 2024 ChefNet.com. All rights reserved. | Copyright 2022</p>
    </div>
    </footer>