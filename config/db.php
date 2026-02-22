<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "agence";

$conn = new mysqli($host, $user, $pass, $db);

if($conn->connect_error){
    die("Erreur de connexion à la base de données : " . $conn->connect_error);
}
?>
