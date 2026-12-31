<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "complate_shul";

// Create connection
$conn = mysqli_connect("localhost", "root", "", "complate_shul");
// Check connection
if (!$conn) {
   die("Connection failed: " . mysqli_connect_error());
}else{
     //echo "Connected successfully";
}

// mysqli_close($conn);   
// IMPORTANT: UTF-8 support
mysqli_set_charset($conn, "utf8mb4");
?>
