<?php
require_once 'server/connection.php';
session_start();

// Récupérer les informations du formulaire de connexion
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Vérifier si les champs ne sont pas vides
if (empty($email) || empty($password)) {
    $_SESSION['error_message'] = "Veuillez remplir tous les champs.";
    header("Location: login_admin.php");
    exit;
}

// Préparer et exécuter la requête pour vérifier les informations d'identification
$sql = "SELECT * FROM Utilisateur WHERE email = ? AND role = 'admin'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Vérifier si un utilisateur correspondant est trouvé
if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    // Vérifier le mot de passe avec password_verify
    if (password_verify($password, $user['motDePasse'])) {
        // Mot de passe correct, créer une session
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $user['email'];
        $_SESSION['role'] = $user['role']; // Ajouter le rôle pour une vérification facile
        header("Location: dashboard_admin.php");
        exit;
    } else {
        $_SESSION['error_message'] = "Email ou mot de passe incorrect.";
        header("Location: login_admin.php");
        exit;
    }
} else {
    $_SESSION['error_message'] = "Email ou mot de passe incorrect.";
    header("Location: login_admin.php");
    exit;
}

// Fermer la connexion
$stmt->close();
$conn->close();
?>