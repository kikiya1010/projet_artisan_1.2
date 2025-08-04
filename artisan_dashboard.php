<?php
session_start();
require_once 'server/connection.php';

// Vérifiez si l'utilisateur est connecté en tant qu'artisan
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'artisan') {
    header('Location: login_artisan.php');
    exit();
}

$artisan_id = $_SESSION['user_id'];
$shop = [];
$products = [];

// Récupérer les informations de la boutique de l'artisan
try {
    $stmt = $conn->prepare("SELECT * FROM Boutique WHERE artisan_id = ?");
    $stmt->bind_param("i", $artisan_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $shop = $result->fetch_assoc();
    }
    $stmt->close();
} catch (Exception $e) {
    echo "<p class='text-danger'>Une erreur est survenue: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Récupérer les produits de la boutique de l'artisan
try {
    if (isset($shop['id'])) {
        $stmt = $conn->prepare("SELECT * FROM Produit WHERE boutique_id = ?");
        $stmt->bind_param("i", $shop['id']);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        $stmt->close();
    }
} catch (Exception $e) {
    echo "<p class='text-danger'>Une erreur est survenue: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Artisan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" rel="stylesheet">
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
            </ul>
            <!-- Ajout du logo utilisateur -->
            <a href="update_profile.php" class="btn btn-outline-primary me-2">
                <i class="fas fa-user"></i>
            </a>
            <a href="logout.php" class="btn btn-outline-danger">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container mt-5 pt-5">
    <h2 class="text-center mb-4">Tableau de Bord Artisan</h2>
    <p class="text-center">Gérez votre boutique et vos produits ici.</p>

    <?php if (!empty($shop)) : ?>
        <div class="card mb-4 shadow-lg">
            <div class="card-body">
                <h5 class="card-title">Votre Boutique : <?php echo isset($shop['nom']) ? htmlspecialchars($shop['nom']) : 'Nom non disponible'; ?></h5>
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <img src="<?php echo isset($shop['image']) && !empty($shop['image']) ? htmlspecialchars($shop['image']) : 'assets/imgs/default_shop_image.jpg'; ?>" alt="Logo de la Boutique" class="img-fluid mb-3 rounded">
                    </div>
                    <div class="col-md-8">
                        <form action="upload_logo.php" method="POST" enctype="multipart/form-data" class="d-flex align-items-center gap-3">
                            <input type="hidden" name="boutique_id" value="<?php echo $shop['id']; ?>">
                            <label for="logo" class="form-label mb-0">Changer le logo :</label>
                            <input type="file" name="logo" id="logo" class="form-control w-50" required>
                            <button type="submit" class="btn btn-primary">Mettre à jour le logo</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section pour ajouter un nouveau produit -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Vos Produits</h4>
            <button class="btn btn-success" onclick="location.href='add_product.php'">Ajouter un Produit</button>
        </div>

        <!-- Tableau des produits -->
        <div class="card shadow-lg">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Nom</th>
                                <th>Description</th>
                                <th>Prix</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (count($products) > 0) : ?>
                            <?php foreach ($products as $product) : ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['nom']); ?></td>
                                    <td><?php echo htmlspecialchars($product['description']); ?></td>
                                    <td><?php echo htmlspecialchars($product['prix']); ?> €</td>
                                    <td><img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['nom']); ?>" width="50" class="rounded"></td>
                                    <td>
                                        <button onclick="location.href='edit_product.php?id=<?php echo $product['id']; ?>'" class="btn btn-warning btn-sm">Modifier</button>
                                        <button onclick="if(confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')) { location.href='delete_product.php?id=<?php echo $product['id']; ?>'; }" class="btn btn-danger btn-sm">Supprimer</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="5" class="text-center">Aucun produit disponible</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else : ?>
        <p class="text-center">Vous n'avez pas encore créé de boutique.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>