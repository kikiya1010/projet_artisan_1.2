<?php
require_once 'server/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $order_id = $_POST['id'];

    try {
        $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $stmt->close();
        header("Location: manage_orders.php");
        exit();
    } catch (Exception $e) {
        echo "<p class='text-danger'>Erreur lors de la suppression de la commande : " . htmlspecialchars($e->getMessage()) . "</p>";
        exit();
    }
} else {
    header("Location: manage_orders.php");
    exit();
}
?>