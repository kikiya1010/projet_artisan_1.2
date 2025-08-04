<nav class="navbar navbar-expand-lg navbar-light bg-light py-3 fixed-top">
    <div class="container">
        <!-- Logo -->
        <img id="logo" src="assets/imgs/logo.jpeg" alt="Logo"/>

        <!-- Bouton pour mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Contenu de la navigation -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Liste des liens alignés à gauche -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link active" href="dashboard_admin.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_artisans.php">Artisans</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_boutiques.php">Boutiques</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_products.php">Produits</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_users.php">Utilisateurs</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_orders.php">Commandes</a></li>
                <li class="nav-item"><a class="nav-link" href="stats_admin.php">Statistiques</a></li>
            </ul>

            <!-- Icône de déconnexion alignée à droite -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link text-danger" href="logout.php" title="Déconnexion">
                        <i class="fas fa-sign-out-alt fa-lg"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>