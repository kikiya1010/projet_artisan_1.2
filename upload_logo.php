<?php
require_once 'server/connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['boutique_id']) && isset($_FILES['logo'])) {
    $boutique_id = $_POST['boutique_id'];
    $image = $_FILES['logo'];

    // Vérifiez que l'image a été téléchargée correctement
    if ($image['error'] == 0) {
        $imageName = 'shop_' . $boutique_id . '_' . basename($image['name']);
        $imagePath = 'assets/imgs/shopImgs/' . $imageName;

        // Déplacez le fichier téléchargé vers le dossier approprié
        if (move_uploaded_file($image['tmp_name'], $imagePath)) {
            try {
                // Mettre à jour l'image dans la base de données
                $stmt = $conn->prepare("UPDATE Boutique SET image = ? WHERE id = ?");
                $stmt->bind_param("si", $imagePath, $boutique_id);
                $stmt->execute();
                $stmt->close();

                // Rediriger vers le tableau de bord artisan avec un message de succès
                header("Location: artisan_dashboard.php?success=1");
                exit();
            } catch (Exception $e) {
                echo "<p class='text-danger'>Une erreur est survenue: " . htmlspecialchars($e->getMessage()) . "</p>";
            }
        } else {
            echo "<p class='text-danger'>Une erreur est survenue lors du téléchargement de l'image.</p>";
        }
    } else {
        echo "<p class='text-danger'>Une erreur est survenue lors du téléchargement de l'image.</p>";
    }
} else {
    header("Location: artisan_dashboard.php");
    exit();
}
