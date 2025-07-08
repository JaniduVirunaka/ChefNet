<?php

require 'config.php';

    // Retrieve form data
    $userName = $_POST["user-name"];
    $position = $_POST["position"];
    $category = $_POST["category"];
    $recipeName = $_POST["recipe-name"];
    $addRecipe = $_POST["add-recipe"];
    $ingredients = $_POST["ingredients"];


    $sql="INSERT INTO recipe1 VALUES (' $userName','$position','$category',' $recipeName','$addRecipe',' $ingredients')";

    if($con->query($sql))
    {
        echo "Insert Successful";
    }

    else{
        echo "Error".$con->error;
    }

    $con->close();

    ?>

   
