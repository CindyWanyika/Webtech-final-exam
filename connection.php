<?php
$servername = "localhost";        
$username = "cindy.kilonzo";      
$password = "1234567";    
$dbname = "webtech_2025A_cindy_kilonzo";   

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  
  die("Connection failed: " . $conn->connect_error);
}

?>