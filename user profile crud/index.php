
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
    $first_name = $_POST['First_Name'];
    $last_name = $_POST['Last_Name'];
    $email = $_POST['Email'];
    $password = $_POST['Password'];

    $sql = "INSERT INTO user_id (First_Name ,Last_Name, Email, Password)
            VALUES('$first_name', '$last_name', '$email', '$password')";

if(mysqli_query($conn, $sql)) {
    echo "<script>alert('Registration successful');</script>";
    // echo "<script>alert('Please enter User credentials to login here ');</script>";
    // header("Location: login.php");
     
    exit();
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
}
mysqli_close($conn);
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>


</head>
<body>
   <form action="index.php" method="POST">
    <p>first name</p><br>
    <input type="text" Name="First_Name" placeholder="First Name">
    <input type="text" Name="Last_Name" placeholder="Last Name">
    <input type="text" Name="Email" placeholder="Email">
    <input type="Password" Name="Password" placeholder="password">
    
    <button type="submit" value="submit">asfasds</button>
   </form>
</body>
</html>