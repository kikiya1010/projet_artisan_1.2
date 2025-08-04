<?php
require_once 'server/connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        $stmt = $conn->prepare("SELECT * FROM Utilisateur WHERE email = ? AND role = 'artisan'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['motDePasse'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            header('Location: artisan_dashboard.php');
            exit();
        } else {
            $_SESSION['login_error'] = "Aucun compte trouvé avec cet email ou mot de passe incorrect.";
            header('Location: login_artisan.php');
            exit();
        }
    } catch (Exception $e) {
        echo "<p class='text-danger'>Une erreur est survenue: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artisan Login</title>

    <!--bootstrap link-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous"> 
    <link rel="stylesheet" href="assets/css/style.css"/>

</head>
<body>

    <!--Navbar-->
    <nav class="navbar navbar-expand-lg navbar-light bg-light py-3 fixed-top">
        <div class="container">
          <img id="logo" src="assets/imgs/logo.jpeg" alt="Logo"/>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse nav-buttons" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="shop.php">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="#">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="contact.php">Contact Us</a>
                </li>   
                <li class="nav-item">
                    <a href="cart.php"><i class="fas fa-shopping-bag"></i></a> 
                    <a href="account.php"> <i class="fas fa-user"></i></a> 
                </li>
            </ul>
          </div>
        </div>
    </nav>

    <!--Artisan Login Form-->
    <section class="my-5 py-5">
        <div class="container text-center mt-3 pt-5">
            <h2 class="font-weight-bold">Artisan Login</h2>
            <p>Login to access your artisan account</p>
            <?php
            if (isset($_SESSION['login_error'])) {
                echo "<div class='alert alert-danger'>" . htmlspecialchars($_SESSION['login_error']) . "</div>";
                unset($_SESSION['login_error']);
            }
            ?>
        </div>
        <div class="mx-auto container">
            <form id="artisan-login-form" action="" method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="form-group mt-3">
                    <input type="submit" class="btn btn-primary" value="Login"/>
                </div>
            </form>
            <div class="form-group mt-3">
                <a href="register_select.php">Don't have an account? Register here</a>
            </div>
        </div>
    </section>

    <!--Footer-->
    <div class="footer-container">
        <div class="footer-links">
    
        <div>
            <ul class="footer-list">
                <li>Delivery</li>
                <li>Return Procedure</li>
                <li>Cookie Policy</li>
            </ul>
        </div>
    
        <div>
            <ul class="footer-list">
                <li>Our Story</li>
                <li>History of Leather</li>              
            </ul>
        </div>

        <div>
            <ul class="footer-list">
                <li>Press</li>
                <li>FAQ</li>
                <li>Contact Us</li>
            </ul>
        </div>

    </div>

    <div style="background-color:#5a0e2b5e;color:white;width: 97vw;" class="text-center mt-5">
        <span>Subscribe to receive product updates and our newsletters.</span>
    </div>

    <div class="social-accounts">
        <i class="fab fa-pinterest-p"></i>
        <i class="fab fa-tiktok"></i>
        <i class="fab fa-facebook-f"></i>
        <i class="fab fa-instagram"></i>
        <i class="fab fa-youtube"></i>
    </div>
    <hr>
    <p class="text-center" style="font-size: small;">Roots @ 2023 All Right Reserved</p>
    </div>

    <!--js part of bootstrap link-->  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>
