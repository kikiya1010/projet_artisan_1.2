<?php
session_start();
require_once 'server/connection.php';

// Vérifiez si l'utilisateur est connecté en tant qu'artisan
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'artisan') {
    header('Location: login_artisan.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $artisan_id = $_SESSION['user_id'];
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    
    // Gérer l'image du produit
    $image_path = 'uploads/images/default_product.jpg'; // valeur par défaut
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/images/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image_path = $target_file;
    }

    // Gérer la vidéo du produit (optionnelle)
    $video_path = NULL;
    if (isset($_FILES['video']) && $_FILES['video']['error'] == 0) {
        $target_dir = "uploads/videos/";
        $target_file = $target_dir . basename($_FILES["video"]["name"]);
        move_uploaded_file($_FILES["video"]["tmp_name"], $target_file);
        $video_path = $target_file;
    }

    try {
        // Récupérer la boutique de l'artisan
        $stmt = $conn->prepare("SELECT id FROM Boutique WHERE artisan_id = ?");
        $stmt->bind_param("i", $artisan_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $boutique = $result->fetch_assoc();
            $boutique_id = $boutique['id'];

            // Insérer le produit dans la table Produit
            $stmt = $conn->prepare("INSERT INTO Produit (nom, description, prix, boutique_id, artisan_id, image, video) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdiiss", $nom, $description, $prix, $boutique_id, $artisan_id, $image_path, $video_path);
            $stmt->execute();

            header("Location: artisan_dashboard.php");
            exit();
        } else {
            echo "<p class='text-danger'>Erreur : Aucune boutique trouvée pour cet artisan.</p>";
        }

        $stmt->close();
    } catch (Exception $e) {
        echo "<p class='text-danger'>Erreur lors de l'ajout du produit : " . htmlspecialchars($e->getMessage()) . "</p>";
    }
} else {
    echo "<p class='text-danger'>Méthode HTTP non autorisée.</p>";
}
?>