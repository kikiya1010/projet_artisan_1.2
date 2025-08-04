<?php
session_start();
require_once '../server/connection.php';

// Vérifier si l'utilisateur est connecté en tant qu'administrateur
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login_admin.php');
    exit();
}

// Récupérer tous les artisans
$artisans = [];
try {
    $stmt = $conn->prepare("SELECT * FROM Artisan");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $artisans[] = $row;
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
    <title>Liste des Artisans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<?php include 'navbar_admin.php'; ?>

<div class="container mt-5 pt-5">
    <h2 class="text-center mb-4">Liste des Artisans</h2>
    <a href="add_artisan.php" class="btn btn-primary mb-3">Ajouter un Artisan</a>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($artisans) > 0) : ?>
                    <?php foreach ($artisans as $artisan) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($artisan['id']); ?></td>
                            <td><?php echo htmlspecialchars($artisan['nom']); ?></td>
                            <td><?php echo htmlspecialchars($artisan['email']); ?></td>
                            <td>
                                <a href="edit_artisan.php?id=<?php echo $artisan['id']; ?>" class="btn btn-warning btn-sm">Modifier</a>
                                <a href="delete_artisan.php?id=<?php echo $artisan['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer cet artisan ?');">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="4" class="text-center">Aucun artisan disponible.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
