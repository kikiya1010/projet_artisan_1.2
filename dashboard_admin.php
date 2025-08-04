<?php
session_start();

// Verify admin session
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login_admin.php');
    exit();
}

// Include connection
require_once 'server/connection.php';

// Fetch data for dashboard cards
try {
    $artisanCount = $conn->query("SELECT COUNT(*) AS total FROM Artisan")->fetch_assoc()['total'];
    $clientCount = $conn->query("SELECT COUNT(*) AS total FROM Client")->fetch_assoc()['total'];
    $orderCount = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];
} catch (Exception $e) {
    die("Error fetching data: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light py-3 fixed-top">
    <div class="container">
        <img id="logo" src="assets/imgs/logo.jpeg" alt="Logo" class="me-3"/>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Adjust alignment with a flex-based layout -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link active" href="dashboard_admin.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_artisans.php">Artisans</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_boutiques.php">Boutiques</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_products.php">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_users.php">Users</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_orders.php">Orders</a></li>
                <li class="nav-item"><a class="nav-link" href="stats_admin.php">Statistics</a></li>
            </ul>
            <!-- Add margin or padding to position 'Logout' button -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link btn btn-danger text-white px-4" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Dashboard Content -->
<div class="container mt-5 pt-5">
    <h1 class="text-center mb-4">Admin Dashboard</h1>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Number of Artisans</h5>
                    <p class="card-text"><?php echo $artisanCount; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Number of Clients</h5>
                    <p class="card-text"><?php echo $clientCount; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Recent Orders</h5>
                    <p class="card-text"><?php echo $orderCount; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>