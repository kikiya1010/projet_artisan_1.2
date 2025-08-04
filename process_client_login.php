<?php
require_once 'server/connection.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les valeurs du formulaire de connexion
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        // Vérifier si l'utilisateur existe dans la base de données
        $stmt = $conn->prepare("SELECT * FROM Utilisateur WHERE email = ? AND role = 'client'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Vérifier le mot de passe
            if (password_verify($password, $user['motDePasse'])) {
                // Stocker les informations de l'utilisateur dans la session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['nom'];

                // Rediriger vers la page d'accueil du client
                header("Location: index.php");
                exit();
            } else {
                $_SESSION['error_message'] = "Mot de passe incorrect. Veuillez réessayer.";
                header("Location: login_client.php");
                exit();
            }
        } else {
            $_SESSION['error_message'] = "Aucun compte trouvé avec cet email. Veuillez vérifier ou créer un nouveau compte.";
            header("Location: login_client.php");
            exit();
        }

        $stmt->close();
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Une erreur est survenue : " . htmlspecialchars($e->getMessage());
        header("Location: login_client.php");
        exit();
    }
} else {
    $_SESSION['error_message'] = "Méthode HTTP non autorisée.";
    header("Location: login_client.php");
    exit();
}
?>