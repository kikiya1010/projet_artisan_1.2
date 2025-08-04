<?php
require_once 'server/connection.php';
session_start();

// Vérifiez si l'utilisateur est connecté en tant qu'artisan
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'artisan') {
    header('Location: login_artisan.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $artisan_id = $_SESSION['user_id'];

    try {
        // Supprimer le produit de la base de données
        $stmt = $conn->prepare("DELETE FROM Produit WHERE id = ? AND artisan_id = ?");
        $stmt->bind_param("ii", $product_id, $artisan_id);
        $stmt->execute();
        $stmt->close();

        header("Location: artisan_dashboard.php");
        exit;
    } catch (Exception $e) {
        echo "<p class='text-danger'>Une erreur est survenue lors de la suppression du produit : " . htmlspecialchars($e->getMessage()) . "</p>";
        exit;
    }
} else {
    echo "<p class='text-danger'>Requête invalide.</p>";
    exit;
}
?>
