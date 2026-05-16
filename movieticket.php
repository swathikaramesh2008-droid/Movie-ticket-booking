<?php
$conn = mysqli_connect("localhost", "root", "", "my project");

if (!$conn) {
    die("Connection failed");
}

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirmpassword = $_POST['confirmpassword'];


$sql = "INSERT INTO swathi (username, email, password, confirmpassword)
        VALUES ('$username', '$email', '$password', '$confirmpassword')";

if (mysqli_query($conn, $sql)) {
    echo "<h2 style='color:green;'>Welcome, $username</h2>";
}    
 else {
    echo "Error: " . mysqli_error($conn);
 }   

 mysqli_close($conn);
 ?>