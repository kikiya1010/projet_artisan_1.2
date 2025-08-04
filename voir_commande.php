<?php
session_start();
require_once 'server/connection.php';

// Vérification de l'accès admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login_admin.php');
    exit();
}

// Vérification de l'ID de la commande
if (!isset($_GET['id'])) {
    die("Aucune commande sélectionnée.");
}

$order_id = $_GET['id'];

// Récupérer les informations de la commande
$order_query = $conn->prepare("SELECT o.*, u.nom AS client_nom, u.email AS client_email
                               FROM orders o
                               JOIN Utilisateur u ON o.user_id = u.id
                               WHERE o.id = ?");
$order_query->bind_param("i", $order_id);
$order_query->execute();
$order_result = $order_query->get_result();

if ($order_result->num_rows === 0) {
    die("Commande introuvable.");
}
$order = $order_result->fetch_assoc();

// Récupérer les produits associés à la commande
$products_query = $conn->prepare("SELECT oi.product_name, oi.product_price, oi.product_quantity, oi.product_image
                                  FROM order_items oi
                                  WHERE oi.order_id = ?");
$products_query->bind_param("i", $order_id);
$products_query->execute();
$products_result = $products_query->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la Commande</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="container mt-5 pt-5">
    <h1 class="mb-4">Détails de la Commande</h1>

    <!-- Informations générales de la commande -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Commande #<?php echo htmlspecialchars($order['id']); ?></h5>
            <p><strong>Date :</strong> <?php echo htmlspecialchars($order['order_date']); ?></p>
            <p><strong>Statut :</strong> <?php echo htmlspecialchars($order['order_status']); ?></p>
            <p><strong>Client :</strong> <?php echo htmlspecialchars($order['client_nom']); ?> (<?php echo htmlspecialchars($order['client_email']); ?>)</p>
            <p><strong>Coût Total :</strong> <?php echo number_format($order['order_cost'], 2); ?> €</p>

            <!-- Formulaire pour changer le statut de la commande -->
            <form method="POST" action="update_order_status.php">
                <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order['id']); ?>">
                <div class="mb-3">
                    <label for="order_status" class="form-label">Modifier le statut</label>
                    <select name="order_status" id="order_status" class="form-select">
                        <option value="on_hold" <?php echo $order['order_status'] === 'on_hold' ? 'selected' : ''; ?>>En attente</option>
                        <option value="completed" <?php echo $order['order_status'] === 'completed' ? 'selected' : ''; ?>>Complétée</option>
                        <option value="cancelled" <?php echo $order['order_status'] === 'cancelled' ? 'selected' : ''; ?>>Annulée</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
            </form>
        </div>
    </div>

    <!-- Produits associés à la commande -->
    <h2>Produits</h2>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($product = $products_result->fetch_assoc()): ?>
                <tr>
                    <td><img src="<?php echo htmlspecialchars($product['product_image']); ?>" alt="Image Produit" width="50"></td>
                    <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                    <td><?php echo number_format($product['product_price'], 2); ?> €</td>
                    <td><?php echo htmlspecialchars($product['product_quantity']); ?></td>
                    <td><?php echo number_format($product['product_price'] * $product['product_quantity'], 2); ?> €</td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>