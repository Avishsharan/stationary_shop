<?php
// Get values from POST
$a = $_POST["n"];
$b = $_POST["a"];
$c = $_POST["d"];
$d = $_POST["g"];
$e = $_POST["e"];
$f = $_POST["p"];
$g = $_POST["s"];
$h = $_POST["ph"];
$i = $_POST["aph"];
$j = $_POST["add"];
$k = $_POST["o"];
$l = $_POST["nat"];
$m = $_POST["aad"];

// Database credentials
$servername = "localhost";
$username = "root";        // Replace with your DB username
$password = "";            // Replace with your DB password
$dbname = "parlour";   // Your database name

// Create connection using MySQLi
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL Insert query
$sql = "INSERT INTO items1 (n, a, d, g, e, p,s,ph,aph,add,o,nat,aad) VALUES ('$a', '$b', '$c', '$d', '$e', '$f','$g','$h','$i','$j','$k','$l','$m')";

// Execute query
if ($conn->query($sql) === TRUE) {
    echo "Your Order successfully Placed";
    include("register.php");
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>
