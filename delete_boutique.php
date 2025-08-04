<?php
session_start();
require_once 'server/connection.php';

// Vérifiez si l'utilisateur est connecté en tant qu'admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login_admin.php');
    exit();
}

// Vérifiez si un ID est passé
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Convertir l'ID en entier pour éviter les injections SQL

    try {
        // Supprimer la boutique de la base de données
        $stmt = $conn->prepare("DELETE FROM Boutique WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $_SESSION['success_message'] = "Boutique supprimée avec succès.";
        } else {
            $_SESSION['error_message'] = "Aucune boutique trouvée avec cet ID.";
        }

        $stmt->close();
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Erreur lors de la suppression : " . $e->getMessage();
    }
}

// Redirection vers la page de gestion des boutiques
header('Location: manage_boutiques.php');
exit();
?>