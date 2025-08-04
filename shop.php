<?php
require_once 'server/connection.php';
session_start();

// Vérifier si l'utilisateur est un client connecté
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header('Location: index.php');
    exit();
}

// Récupérer toutes les boutiques créées par les artisans
$shops = [];
try {
    // Requête SQL mise à jour pour sélectionner les boutiques et les noms d'artisans
    $stmt = $conn->prepare("SELECT Boutique.id, Boutique.nom AS boutique_nom, Artisan.nom AS artisan_nom, 
                           IFNULL(Boutique.image, 'assets/imgs/default_shop_image.jpg') AS image
                           FROM Boutique 
                           LEFT JOIN Artisan ON Boutique.artisan_id = Artisan.id
                           WHERE Boutique.artisan_id IS NOT NULL");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $shops[] = $row;
    }
    $stmt->close();
} catch (Exception $e) {
    echo "<p class='text-danger'>Une erreur est survenue: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>
    
    <!--bootstrap link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" rel="stylesheet">
    <!--css link-->
    <link rel="stylesheet" href="assets/css/style.css"/>
</head>
<body>

    <!--Navbar-->
    <nav class="navbar navbar-expand-lg navbar-light bg-light py-3 fixed-top">
        <div class="container">
            <img id="logo" src="assets/imgs/logo.jpeg"/>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse nav-buttons" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="shop.php">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contact.php">Contact Us</a>
                    </li>
                </ul>
                <a href="cart.php"><i class="fas fa-shopping-bag"></i></a>
                <a href="update_profile.php"> <i class="fas fa-user"></i></a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </div>
    </nav>

    <!-- Shop Section -->
    <section id="featured" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
            <h1>Our Boutiques</h1>
            <hr>
            <h5>Explore the boutiques created by our talented artisans</h5>
        </div>

        <div class="row mx-auto container-fluid">
            <?php foreach ($shops as $shop) : ?>
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($shop['image']); ?>" class="card-img-top" alt="Image de la Boutique">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($shop['boutique_nom']); ?></h5>
                            <p class="card-text">Artisan : <?php echo htmlspecialchars($shop['artisan_nom']); ?></p>
                            <a href="boutique.php?id=<?php echo $shop['id']; ?>" class="btn btn-primary">Voir la Boutique</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>