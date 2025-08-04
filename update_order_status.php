<?php
session_start();
require_once 'server/connection.php';

// Vérification de l'accès admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login_admin.php');
    exit();
}

// Vérification des données reçues
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['order_status'])) {
    $order_id = $_POST['order_id'];
    $order_status = $_POST['order_status'];

    // Vérification des valeurs du statut
    $valid_statuses = ['on_hold', 'completed', 'cancelled'];
    if (!in_array($order_status, $valid_statuses)) {
        die("Statut invalide.");
    }

    try {
        // Mise à jour du statut de la commande
        $stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
        $stmt->bind_param("si", $order_status, $order_id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $_SESSION['success_message'] = "Statut de la commande mis à jour avec succès.";
        } else {
            $_SESSION['error_message'] = "Aucune modification effectuée ou commande introuvable.";
        }

        $stmt->close();
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Erreur lors de la mise à jour : " . htmlspecialchars($e->getMessage());
    }

    // Redirection vers la page des détails de la commande
    header("Location: voir_commande.php?id=" . $order_id);
    exit();
} else {
    die("Requête invalide.");
}