<?php
include('connection.php');

// Requête pour obtenir les produits depuis la table Produit
$sql = "SELECT * FROM Produit";
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

$products = array();
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode($products);
?>
