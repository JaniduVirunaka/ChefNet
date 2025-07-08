function deleteRecipe(recipe_id) {
    if (confirm("Are you sure you want to delete this recipe?")) {
        // Send an AJAX request to delete the recipe
        var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                // Display the response message
                alert(this.responseText);
                // Remove the recipe from the DOM
                var recipeElement = document.getElementById("recipe_" + recipe_id);
                if (recipeElement) {
                    recipeElement.remove();
                }
            }
        };
        xhttp.open("GET", "delete_recipe.php?id=" + recipe_id, true);
        xhttp.send();
    }
}
