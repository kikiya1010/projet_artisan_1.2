<?php
session_start();
require_once 'server/connection.php';

// Vérification de la session admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login_admin.php');
    exit();
}

// Vérification des données reçues
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $user_id = $_POST['id'];

    try {
        // Suppression de l'utilisateur
        $stmt = $conn->prepare("DELETE FROM Utilisateur WHERE id = ? AND role != 'admin'");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $_SESSION['success_message'] = "Utilisateur supprimé avec succès.";
        } else {
            $_SESSION['error_message'] = "Impossible de supprimer cet utilisateur.";
        }

        $stmt->close();
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Erreur lors de la suppression : " . htmlspecialchars($e->getMessage());
    }

    // Redirection
    header("Location: manage_users.php");
    exit();
} else {
    die("Requête invalide.");
}