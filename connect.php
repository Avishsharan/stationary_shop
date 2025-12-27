<?php
// Get values from POST
$a = $_POST["n"];
$b = $_POST["a"];
$c = $_POST["d"];
$d = $_POST["g"];
$e = $_POST["e"];
$f = $_POST["p"];

// Database credentials
$servername = "localhost";
$username = "root";        // Replace with your DB username
$password = "";            // Replace with your DB password
$dbname = "stationary1";   // Your database name

// Create connection using MySQLi
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL Insert query
$sql = "INSERT INTO items1 (n, a, d, g, e, p) VALUES ('$a', '$b', '$c', '$d', '$e', '$f')";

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
