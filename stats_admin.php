<?php
session_start();
require_once 'server/connection.php';

// Vérifiez si l'utilisateur est un admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login_admin.php');
    exit();
}

// Récupérer les statistiques
try {
    $artisanCount = $conn->query("SELECT COUNT(*) AS total FROM Artisan")->fetch_assoc()['total'];
    $boutiqueCount = $conn->query("SELECT COUNT(*) AS total FROM Boutique")->fetch_assoc()['total'];
    $productCount = $conn->query("SELECT COUNT(*) AS total FROM Produit")->fetch_assoc()['total'];
    $clientCount = $conn->query("SELECT COUNT(*) AS total FROM Client")->fetch_assoc()['total'];
    $orderCount = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];
} catch (Exception $e) {
    die("Erreur lors de la récupération des statistiques : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="container mt-5 pt-5">
    <h1 class="text-center mb-4">Statistiques Administratives</h1>
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Nombre d'Artisans</h5>
                    <p class="card-text"><?php echo $artisanCount; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Nombre de Boutiques</h5>
                    <p class="card-text"><?php echo $boutiqueCount; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Nombre de Produits</h5>
                    <p class="card-text"><?php echo $productCount; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Nombre de Clients</h5>
                    <p class="card-text"><?php echo $clientCount; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Nombre de Commandes</h5>
                    <p class="card-text"><?php echo $orderCount; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>