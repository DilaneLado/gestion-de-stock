<?php
$idclient = $_GET['key'] ?? null;
?>
<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
  * {
    box-sizing: border-box;
  }

  .overlay {
    padding: 40px 30px;
    border-radius: 20px;
    max-width: 960px;
    width: 90%;
    text-align: center;
  }

  h1 {
    color: #f0f0f0;
    margin-bottom: 40px;
    font-weight: 700;
    text-shadow: 0 2px 6px rgba(0,0,0,0.7);
  }

  .container {
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
    justify-content: center;
  }

  .card {
    background: rgba(255, 255, 255, 0.15);
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    width: 300px;
    cursor: pointer;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    user-select: none;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    color: #fff;
    padding-top: 20px;
  }

  .card:hover {
    transform: translateY(-10px);
    box-shadow: 0 14px 28px rgba(0,0,0,0.5);
  }

  .card i {
    font-size: 80px;
    margin-bottom: 20px;
  }

  .gros-icon {
    color: #00c3ff;
  }

  .detail-icon {
    color: #ffaa00;
  }

  .card h2 {
    margin: 10px 0 12px;
    font-size: 1.9rem;
    font-weight: 700;
  }

  .card p {
    font-size: 1.05rem;
    padding: 0 20px 20px;
    line-height: 1.4;
  }
</style>

<center>
  <div class="overlay">
    <h1>Choisissez le type de vente</h1>
    <div class="container">
      <?php if ($idclient): ?>
        <div class="card" onclick="window.location.href='app.php?vue=achatgros&key=<?= $idclient ?>'">
          <i class="fas fa-boxes gros-icon"></i>
          <h2>Vente en GROS</h2>
          <p> gestion vente en gros</p>
        </div>
        <div class="card" onclick="window.location.href='app.php?vue=achatdetail&key=<?= $idclient ?>'">
          <i class="fas fa-box detail-icon"></i>
          <h2>Vente en DÉTAIL</h2>
          <p> gestion vente en détail</p>
        </div>
      <?php else: ?>
        <div class="card" onclick="window.location.href='app.php?vue=newachatgros'">
          <i class="fas fa-boxes gros-icon"></i>
          <h2>Vente en GROS</h2>
          <p> Vente en gros</p>
        </div>
        <div class="card" onclick="window.location.href='app.php?vue=newachatdetail'">
          <i class="fas fa-box detail-icon"></i>
          <h2>Vente en DÉTAIL</h2>
          <p> Vente en détail</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</center>
