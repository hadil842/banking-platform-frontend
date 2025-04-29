<?php 
$host = "localhost";
$user = "root";
$password = ""; 
$dbname = "users";

// Try to connect
$conn = mysqli_connect($host, $user, $password, $dbname);

// Check the connection
if (!$conn) {
    // Connection failed
    die("Échec de la connexion à la base de données: " . mysqli_connect_error());
}
?>
