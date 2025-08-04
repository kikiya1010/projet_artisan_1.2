<?php
$host = 'localhost';
$db = 'artisan_store';
$user = 'root'; 
$pass = 'root'; 

$conn = new mysqli($host, $user, $pass, $db);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}
?>
