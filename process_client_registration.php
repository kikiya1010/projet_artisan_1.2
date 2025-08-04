<?php
require_once 'server/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les valeurs du formulaire d'inscription
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Vérifier si l'email est déjà utilisé
    $stmt = $conn->prepare("SELECT * FROM Utilisateur WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        echo "<p class='text-danger'>Cet email est déjà utilisé. Veuillez en utiliser un autre.</p>";
        exit;
    }
    $stmt->close();

    // Hash du mot de passe
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        // Préparer la requête pour insérer un nouveau client dans la base de données
        $stmt = $conn->prepare("INSERT INTO Utilisateur (nom, email, motDePasse, role) VALUES (?, ?, ?, 'client')");
        $stmt->bind_param("sss", $name, $email, $hashed_password);
        $stmt->execute();
        $stmt->close();

        // Rediriger vers la page de connexion du client après inscription réussie
        header("Location: login_client.php");
        exit();
    } catch (Exception $e) {
        echo "<p class='text-danger'>Une erreur est survenue lors de l'enregistrement : " . htmlspecialchars($e->getMessage()) . "</p>";
    }
} else {
    echo "<p class='text-danger'>Méthode HTTP non autorisée.</p>";
}
?>
