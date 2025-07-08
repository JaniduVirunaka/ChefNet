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