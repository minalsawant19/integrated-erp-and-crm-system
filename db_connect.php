<?php
$servername = "localhost";
$username = "shulventures_shulvent_shulventures	
";
$password = "Bwd%*UKa0I2o";
$dbname = "shulventures_shulvent";

// Create connection
$conn = mysqli_connect("localhost", "shulventures_shulvent_shulventures", "Bwd%*UKa0I2o", "shulventures_shulvent");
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