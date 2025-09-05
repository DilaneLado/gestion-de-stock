<?php 
  require_once 'service.php';
  if (isset($_SESSION['error'])) {
    $package->getErrorMessage($_SESSION['error']);
    unset($_SESSION['error']);
  }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil - Application Gestion de Stock</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #121212;
      color: #eaeaea;
      font-family: 'Segoe UI', sans-serif;
    }

    .bg-dark-blue {
      background-color: #1f2d3d !important;
    }

    .navbar-dark .navbar-brand,
    .navbar-dark .nav-link {
      color: #fff;
    }

    .navbar-dark .nav-link:hover {
      color: #ffc107;
    }

    .hero {
      padding: 80px 0;
      text-align: center;
      background: linear-gradient(180deg, #1f2d3d 0%, #121212 100%);
      color: white;
    }

    .hero h1 {
      font-size: 2.8rem;
      margin-bottom: 20px;
    }

    .hero p {
      font-size: 1.2rem;
      color: #ccc;
    }

    .btn-primary {
      background-color: #ffc107;
      color: #121212;
      border: none;
    }

    .btn-primary:hover {
      background-color: #e0a800;
    }

    .kpi-card {
      background-color: #1e1e2f;
      border-radius: 1rem;
      padding: 1.5rem;
      text-align: center;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
      transition: 0.3s ease;
    }

    .kpi-card:hover {
      transform: scale(1.03);
    }

    .kpi-value {
      font-size: 2.2rem;
      font-weight: bold;
      color: #ffc107;
    }

    .kpi-label {
      color: #ccc;
      font-size: 1rem;
    }

    .preview-section {
      background-color: #1a1a2a;
      border-radius: 1rem;
      padding: 2rem;
      margin-top: 2rem;
    }

    .product-card {
      background-color: #2a2a3d;
      border: none;
      border-radius: 1rem;
      overflow: hidden;
    }

    .product-card img {
      height: 140px;
      object-fit: cover;
      width: 100%;
    }

    .card-title, .card-text {
      color: #eaeaea;
    }

    footer {
      background-color: #1f2d3d;
      color: #ccc;
    }

    footer a {
      color: #ffc107;
      text-decoration: none;
    }

    .auth-container {
      background-color: #2b2b3d;
      border-radius: 1rem;
      padding: 2rem;
    }

    .auth-title {
      color: #ffc107;
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark-blue">
    <div class="container">
      <a class="navbar-brand" href="#">Gestion de Stock</a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="nav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="#">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Tableau de bord</a></li>
          <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Produits</a></li>
          <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Entrées / Sorties</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <div class="container">
      <h1>Bienvenue sur la plateforme interne</h1>
      <p>Connectez-vous pour accéder aux fonctionnalités de gestion des stocks, des produits, des entrées/sorties et bien plus.</p>
      <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#loginModal">Se connecter</button>
    </div>
  </section>

  <!-- KPIs -->
  <div class="container my-5">
    <div class="row g-4">
      <div class="col-md-3">
        <div class="kpi-card">
          <div class="kpi-value">--</div>
          <div class="kpi-label">Produits enregistrés</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="kpi-card">
          <div class="kpi-value">--</div>
          <div class="kpi-label">Commandes en cours</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="kpi-card">
          <div class="kpi-value">--</div>
          <div class="kpi-label">Alertes de stock</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="kpi-card">
          <div class="kpi-value">--</div>
          <div class="kpi-label">Fournisseurs</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Aperçu Produits -->
  <div class="container">
    <h3 class="mb-4">Quelques produits (aperçu)</h3>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card product-card">
          <img src="images/produit1.jpg" alt="Produit">
          <div class="card-body">
            <h5 class="card-title">Produit A</h5>
            <p class="card-text">Quantité : --</p>
            <p class="card-text">Prix : -- Fcfa</p>
          </div>
        </div>
      </div>
      <!-- autres produits -->
    </div>
  </div>

  <!-- Aperçu tableau de bord -->
  <div class="container preview-section mt-5 text-center">
    <h3>Aperçu du système</h3>
    <p>Visualisez vos stocks, suivez les entrées/sorties et accédez aux rapports dès connexion.</p>
    <a class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#loginModal">Voir le tableau de bord</a>
  </div>

  <!-- MODALE CONNEXION -->
  <div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content auth-container">
        <div class="modal-header border-0">
          <h5 class="modal-title auth-title">
            <i class="bi bi-person-circle me-2"></i>Connexion Gestionnaire
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form action="controller/connexioncontroller.php" method="POST" class="fade-in">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" placeholder="Votre email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" class="form-control" name="password" placeholder="Mot de passe" required>
          </div>
          <input type="submit" class="btn btn-primary w-100" value="Connexion">
        </form>
      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="text-center py-4 mt-auto">
    <p class="mb-0">&copy; 2025 Plateforme interne de gestion de stock.</p>
  </footer>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
