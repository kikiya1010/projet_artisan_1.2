<?php
require_once 'server/connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password']; 
    $boutiqueName = $_POST['boutique'];

    // Vérifier si l'email existe déjà
    $stmt = $conn->prepare("SELECT id FROM Utilisateur WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->fetch()) {
        echo "Un compte avec cet email existe déjà.";
        exit;
    }
    $stmt->close();

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $conn->begin_transaction();

    try {
        // Insère d'abord dans la table Utilisateur
        $stmt = $conn->prepare("INSERT INTO Utilisateur (nom, email, motDePasse, role) VALUES (?, ?, ?, 'artisan')");
        $stmt->bind_param("sss", $name, $email, $hashed_password);
        $stmt->execute();
        $user_id = $stmt->insert_id;

        // Insérer ensuite dans la table Artisan
        $stmt = $conn->prepare("INSERT INTO Artisan (id, nom) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $name);
        $stmt->execute();

        // Insérer ensuite dans la table Boutique et associer l'ID de l'artisan
        $stmt = $conn->prepare("INSERT INTO Boutique (nom, artisan_id) VALUES (?, ?)");
        $stmt->bind_param("si", $boutiqueName, $user_id);
        $stmt->execute();

        $conn->commit();
        header("Location: login_artisan.php");
        exit();
    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        echo "Erreur lors de l'enregistrement : " . $exception->getMessage();
    }
} else {
    echo "Méthode HTTP non gérée.";
}
?>