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
        // Récupérer le produit à modifier
        $stmt = $conn->prepare("SELECT * FROM Produit WHERE id = ? AND artisan_id = ?");
        $stmt->bind_param("ii", $product_id, $artisan_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            echo "<p class='text-danger'>Produit non trouvé.</p>";
            exit;
        }

        $product = $result->fetch_assoc();
        $stmt->close();
    } catch (Exception $e) {
        echo "<p class='text-danger'>Une erreur est survenue : " . htmlspecialchars($e->getMessage()) . "</p>";
        exit;
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $product_id = $_POST['id'];
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $artisan_id = $_SESSION['user_id'];

    // Gestion de l'upload de l'image
    $imagePath = $_POST['current_image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imageDir = 'uploads/images/';
        $imagePath = $imageDir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
    }

    // Gestion de l'upload de la vidéo
    $videoPath = $_POST['current_video'];
    if (isset($_FILES['video']) && $_FILES['video']['error'] == 0) {
        $videoDir = 'uploads/videos/';
        $videoPath = $videoDir . basename($_FILES['video']['name']);
        move_uploaded_file($_FILES['video']['tmp_name'], $videoPath);
    }

    try {
        // Mettre à jour le produit dans la base de données
        $stmt = $conn->prepare("UPDATE Produit SET nom = ?, description = ?, prix = ?, image = ?, video = ? WHERE id = ? AND artisan_id = ?");
        $stmt->bind_param("ssissii", $nom, $description, $prix, $imagePath, $videoPath, $product_id, $artisan_id);
        $stmt->execute();
        $stmt->close();

        header("Location: artisan_dashboard.php");
        exit;
    } catch (Exception $e) {
        echo "<p class='text-danger'>Une erreur est survenue lors de la mise à jour du produit : " . htmlspecialchars($e->getMessage()) . "</p>";
        exit;
    }
} else {
    echo "<p class='text-danger'>Requête invalide.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Produit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light py-3 fixed-top">
    <div class="container">
        <img id="logo" src="assets/imgs/logo.jpeg" alt="Logo"/>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="shop.php">Boutique</a>
                </li>
                <!-- D'autres liens si nécessaire -->
            </ul>
            <a href="logout.php" class="btn btn-outline-danger">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container mt-5 pt-5">
    <h2>Modifier Produit</h2>
    <form action="edit_product.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id']); ?>">
        <div class="form-group">
            <label for="nom">Nom du produit</label>
            <input type="text" class="form-control" id="nom" name="nom" value="<?php echo htmlspecialchars($product['nom']); ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="prix">Prix</label>
            <input type="number" class="form-control" id="prix" name="prix" value="<?php echo htmlspecialchars($product['prix']); ?>" required>
        </div>
        <div class="form-group">
            <label for="image">Image du produit</label>
            <input type="file" class="form-control" id="image" name="image">
            <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($product['image']); ?>">
            <?php if (!empty($product['image'])): ?>
                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Image du produit" width="100">
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="video">Vidéo du produit</label>
            <input type="file" class="form-control" id="video" name="video">
            <input type="hidden" name="current_video" value="<?php echo htmlspecialchars($product['video']); ?>">
            <?php if (!empty($product['video'])): ?>
                <video width="320" height="240" controls>
                    <source src="<?php echo htmlspecialchars($product['video']); ?>" type="video/mp4">
                    Votre navigateur ne supporte pas la lecture de vidéo.
                </video>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Mettre à jour</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
