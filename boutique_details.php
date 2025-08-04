<?php
require_once 'server/connection.php';
session_start();

// Vérifiez si l'utilisateur est connecté en tant que client
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header('Location: login_client.php');
    exit;
}

// Vérifiez si l'id de la boutique est défini
if (!isset($_GET['id'])) {
    echo "<p class='text-danger'>Boutique non trouvée.</p>";
    exit;
}

$shop_id = $_GET['id'];
$products = [];
try {
    // Récupérer les produits de la boutique sélectionnée
    $stmt = $conn->prepare("SELECT * FROM Produit WHERE boutique_id = ?");
    $stmt->bind_param("i", $shop_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $stmt->close();
} catch (Exception $e) {
    echo "<p class='text-danger'>Une erreur est survenue: " . htmlspecialchars($e->getMessage()) . "</p>";
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la Boutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light py-3 fixed-top">
    <div class="container">
        <a href="index.php" class="navbar-brand">ROOTS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="boutiques.php">Boutiques</a>
                </li>
            </ul>
            <a href="logout.php" class="btn btn-outline-danger">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container mt-5 pt-5">
    <h2>Produits de la Boutique</h2>
    <div class="row">
        <?php if (empty($products)): ?>
            <p>Aucun produit disponible dans cette boutique.</p>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-4">
                    <div class="card mb-4">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="Image du produit">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['nom']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($product['description']); ?></p>
                            <p class="card-text"><strong>Prix: </strong><?php echo htmlspecialchars($product['prix']); ?> €</p>
                            <a href="single_product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">Voir le Produit</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
