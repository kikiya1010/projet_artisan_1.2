<?php
session_start();
require_once 'server/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, motDePasse FROM Utilisateur WHERE email = ? AND role = 'artisan'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['motDePasse'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = 'artisan';
            header("Location: artisan_dashboard.php");
            exit();
        } else {
            // Wrong password
            echo "Le mot de passe est incorrect.";
        }
    } else {
        // No user found
        echo "Aucun compte trouvé avec cet email.";
    }
} else {
    // Bad request method
    echo "Méthode HTTP non gérée.";
}
?>
