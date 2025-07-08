<?php
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if(isset($_POST['id']) && isset($_POST['status']) && $_POST['status'] !== '') {
        $id = $conn->real_escape_string($_POST['id']);
        $status = $conn->real_escape_string($_POST['status']);

        
        $sql = "UPDATE recipeapproval SET Status = '$status' WHERE id = $id";

        if ($conn->query($sql) === TRUE) {
            echo "Record updated successfully";
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }

    header("Location: admindashboard.php"); 
    exit();
}
?>
