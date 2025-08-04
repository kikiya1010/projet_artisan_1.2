<?php
require_once 'server/connection.php';
session_start();

// Vérifier si l'utilisateur est connecté en tant que client
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header('Location: index.php');
    exit();
}

// Vérifier si l'ID de la boutique est passé en paramètre
if (!isset($_GET['id'])) {
    echo "Boutique non spécifiée.";
    exit();
}

$boutique_id = intval($_GET['id']);
$boutique = [];
$products = [];

// Récupérer les informations de la boutique
try {
    $stmt = $conn->prepare("SELECT * FROM Boutique WHERE id = ?");
    $stmt->bind_param("i", $boutique_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $boutique = $result->fetch_assoc();
    } else {
        echo "Boutique non trouvée.";
        exit();
    }
    $stmt->close();
} catch (Exception $e) {
    echo "<p class='text-danger'>Une erreur est survenue: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Récupérer les produits associés à cette boutique
try {
    $stmt = $conn->prepare("SELECT * FROM Produit WHERE boutique_id = ?");
    $stmt->bind_param("i", $boutique_id);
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
    <title><?php echo htmlspecialchars($boutique['nom']); ?> - Produits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
                    <a class="nav-link" href="shop.php">Boutiques</a>
                </li>
            </ul>
            <!-- Bouton Panier avec icône chariot -->
            <a href="cart.php" class="btn btn-outline-primary me-2">
                <i class="fas fa-shopping-cart"></i>
            </a>
            <!-- Bouton Déconnexion avec icône flèche -->
            <a href="logout.php" class="btn btn-outline-danger">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5 pt-5">
    <h2 class="text-center mb-4">Produits de la Boutique : <?php echo htmlspecialchars($boutique['nom']); ?></h2>
    
    <div class="row">
        <?php if (count($products) > 0) : ?>
            <?php foreach ($products as $product) : ?>
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['nom']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['nom']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($product['description']); ?></p>
                            <p class="card-text"><strong>Prix : </strong><?php echo htmlspecialchars($product['prix']); ?> €</p>
                            <!-- Formulaire pour ajouter au panier avec quantité -->
                            <form action="cart.php" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['nom']); ?>">
                                <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($product['prix']); ?>">
                                <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($product['image']); ?>">
                                <div class="mb-3">
                                    <label for="quantity_<?php echo $product['id']; ?>" class="form-label">Quantité</label>
                                    <input type="number" name="product_quantity" id="quantity_<?php echo $product['id']; ?>" class="form-control" value="1" min="1" required>
                                </div>
                                <button type="submit" name="add_to_cart" class="btn btn-primary">Ajouter au Panier</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="text-center">Aucun produit disponible dans cette boutique.</p>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>