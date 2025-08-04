<?php
include 'connection.php';
session_start();

if ($_SESSION['role'] !== 'artisan') {
    header('Location: login.php');
    exit();
}

$sql = "SELECT * FROM Produit WHERE boutique_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['boutique_id']);
$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode($products);
?>
