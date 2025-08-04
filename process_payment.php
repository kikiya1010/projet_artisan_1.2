<?php
session_start();
require_once 'server/connection.php';

if (isset($_GET['orderID'])) {
    $orderID = $_GET['orderID'];

    // Logique de traitement de l'ordre dans la base de données
    $order_status = "paid";

    // Mettre à jour le statut de la commande dans la base de données
    try {
        $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
        $stmt->bind_param("si", $order_status, $orderID);
        $stmt->execute();
        $stmt->close();

        // Redirection vers une page de confirmation de paiement
        header('Location: payment_success.php');
        exit();
    } catch (Exception $e) {
        echo "Erreur lors de la mise à jour de la commande : " . htmlspecialchars($e->getMessage());
    }
} else {
    echo "Aucun paiement valide trouvé.";
}
?>