<?php
// my variables i need to connect to my database
$servername="localhost";
$username="root";
$password="";
$dbname="test";

//creating the connection
$conn = new mysqli($servername, $username, $password, $dbname); 

//checking the connection
// if($conn->connect_error){
//     die("connection failed: " . $conn->connect_error);
// }
// echo "connected successfully";

?>