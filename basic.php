<?php
$conn = mysqli_connect("localhost", "root", "", "sample");

if (!$conn) {
    die("Connection failed");
}

$username = $_POST['username'];

$password = $_POST['password'];



$sql = "INSERT INTO user (username, password)
        VALUES ('$username', '$password')";

if (mysqli_query($conn, $sql)) {
    echo "<h2 style='color:green;'>Welcome, $username</h2>";
}    
 else {
    echo "Error: " . mysqli_error($conn);
 }   

 mysqli_close($conn);
 ?>