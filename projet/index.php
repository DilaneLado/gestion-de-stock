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
  <title>Accueil - Gestion de Stock</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #0e0e0e;
      color: #eaeaea;
      font-family: 'Segoe UI', sans-serif;
    }

    .hero-section {
      padding: 100px 0;
      font-family: Arial, sans-serif;
    justify-content: center;
    align-items: center;
    max-height:150vh;
    background-image:linear-gradient(rgba(0, 0, 0, 0.5),rgba(0, 0, 0, 0.53)),url('image/leo.jpeg');
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
      text-align: center;
    }

    .hero-section h1 {
      font-size: 3rem;
      font-weight: bold;
      margin-bottom: 20px;
    }

    .hero-section p {
      font-size: 1.2rem;
      color: #aaa;
      margin-bottom: 30px;
    }

    .btn-yellow {
      background-color: #ffc107;
      color: #121212;
      font-weight: bold;
      border: none;
    }

    .btn-yellow:hover {
      background-color: #e0a800;
    }

    .features {
      background-color: #1a1a2a;
      padding: 60px 20px;
    }

    .feature-box {
      background-color: #222233;
      border-radius: 1rem;
      padding: 2rem;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
      transition: transform 0.3s;
    }

    .feature-box:hover {
      transform: translateY(-5px);
    }

    .feature-icon {
      font-size: 2rem;
      color: #ffc107;
      margin-bottom: 15px;
    }

    footer {
      background-color: #121212;
      color: #777;
      padding: 30px 0;
    }

    .modal-content {
      background-color: #1f1f2f;
      color: white;
      border: none;
    }

    .modal-header {
      border-bottom: 1px solid #444;
    }

    .form-control {
      background-color: #2b2b3d;
      border: none;
      color: white;
    }

    .form-control:focus {
      background-color: #33334d;
      color: white;
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-black shadow-sm px-4 py-3">
  <div class="container-fluid d-flex justify-content-between">
    <span class="navbar-brand fs-4">🧊 Gestion Stock</span>
    <button class="btn btn-yellow" data-bs-toggle="modal" data-bs-target="#loginModal">
      Connexion
    </button>
  </div>
</nav>

<!-- HERO SECTION -->
<section class="hero-section">
  <div class="container">
    <h1>Bienvenue sur la plateforme de gestion de stock</h1>
    <p>Visualisez, suivez et contrôlez vos produits, entrées et sorties en temps réel.</p>
    <button class="btn btn-yellow btn-lg" data-bs-toggle="modal" data-bs-target="#loginModal">
      Se connecter pour continuer
    </button>
  </div>
</section>

<!-- FEATURES -->
<section class="features">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="feature-box text-center">
          <div class="feature-icon"><i class="bi bi-box-seam"></i></div>
          <h5>Suivi de Stock</h5>
          <p>Gérez vos stocks en temps réel avec alertes sur les seuils critiques.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-box text-center">
          <div class="feature-icon"><i class="bi bi-arrow-left-right"></i></div>
          <h5>Entrées & Sorties</h5>
          <p>Enregistrez les mouvements pour une traçabilité totale des produits.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature-box text-center">
          <div class="feature-icon"><i class="bi bi-bar-chart-line"></i></div>
          <h5>Statistiques</h5>
          <p>Consultez les indicateurs clés : produits actifs, entrées, ruptures…</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MODAL CONNEXION -->
<div class="modal fade" id="loginModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content p-4">
      <div class="modal-header border-0">
        <h5 class="modal-title"><i class="bi bi-lock-fill me-2"></i>Connexion Gestionnaire</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="controller/connexioncontroller.php" method="POST">
        <div class="mb-3">
          <label for="email" class="form-label">Email :</label>
          <input type="email" class="form-control" id="email" name="email" placeholder="ex: admin@entreprise.com" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Mot de passe :</label>
          <input type="password" class="form-control" id="password" name="password" placeholder="********" required>
        </div>
        <button type="submit" class="btn btn-yellow w-100">Connexion</button>
      </form>
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer class="text-center">
  <div class="container">
    <p>&copy; 2025 Plateforme interne de gestion. Tous droits réservés.</p>
    <small>Version 1.0 • Développé par Talla Lionel & Lado Dilane</small>
  </div>
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
