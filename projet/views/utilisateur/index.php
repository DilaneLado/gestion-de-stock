<!-- Liens Bootstrap + Icônes -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
  body {
 
  }

  .container {
    background: rgba(255, 255, 255, 0.03);
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(255, 255, 255, 0.05);
  }

  h2, h4 {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    padding-bottom: 10px;
    margin-bottom: 25px;
    color: #ffffff;
  }

  .card-glass {
    background: rgba(255, 255, 255, 0.02);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(255, 255, 255, 0.07);
    border-radius: 15px;
    padding: 20px;
    color: #ccc;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.3);
  }

  .stat-box {
    background-color: rgba(255, 255, 255, 0.04);
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    margin-bottom: 15px;
    color: #f1f1f1;
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.1);
    transition: 0.3s ease-in-out;
  }

  .stat-box:hover {
    transform: scale(1.05);
    box-shadow: 0 0 25px rgba(0, 123, 255, 0.3);
  }

  .stat-box i {
    font-size: 2rem;
    margin-bottom: 10px;
    display: block;
    color: #0d6efd;
  }

  .table-container {
    overflow-x: auto;
  }

  table.table {
    background-color: rgba(255, 255, 255, 0.02);
    backdrop-filter: blur(8px);
    border-radius: 12px;
    overflow: hidden;
    border-collapse: collapse;
    box-shadow: 0 0 10px rgba(0, 123, 255, 0.1);
  }

  thead {
    background-color: rgba(0, 0, 0, 0.4);
    color: #00d1ff;
    font-weight: 600;
    text-transform: uppercase;
  }

  th, td {
    color: #e1e1e1;
    vertical-align: middle;
    padding: 12px 10px;
    border: none;
  }

  tr {
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
  }

  tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
    transition: background 0.3s ease;
  }

  .btn {
    transition: all 0.2s ease-in-out;
  }

  .btn:hover {
    transform: scale(1.05);
  }

  .timeline {
    list-style: none;
    padding-left: 0;
  }

  .timeline li {
    position: relative;
    padding-left: 30px;
    margin-bottom: 15px;
    color: #bbb;
  }

  .timeline li::before {
    content: '●';
    position: absolute;
    left: 0;
    color: #00aaff;
    font-size: 1.2rem;
    top: 0;
  }

  input#searchInput {
    background-color: rgba(255, 255, 255, 0.05);
    color: #eee;
    border: 1px solid rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(8px);
  }

  input#searchInput::placeholder {
    color: #aaa;
  }

  input#searchInput:focus {
    background-color: rgba(255, 255, 255, 0.08);
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.2);
    color: #fff;
  }
</style>

<?php 
// Supposé : ton tableau $utilisateur est déjà rempli ici
$utilisateur = $userdb->readAll();
var_dump($utilisateur);
?>

<div class="container mt-4">
  <h2><i class="bi bi-people-fill"></i> Gestion des Utilisateurs</h2>

  <!-- Carte de bienvenue -->
  <div class="card-glass mb-4">
    <h4 class="mb-3">Bienvenue dans le panneau de gestion</h4>
    <p>Vous êtes dans l'espace dédié à la gestion des utilisateurs de votre application. Ici, vous pouvez consulter, modifier ou supprimer les utilisateurs enregistrés.</p>
  </div>

  <!-- Statistiques -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="stat-box">
        <i class="bi bi-person-lines-fill"></i>
        <h5>Total utilisateurs</h5>
        <h3>20</h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-box">
        <i class="bi bi-person-check-fill"></i>
        <h5>Administrateurs</h5>
        <h3>
          20
        </h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-box">
        <i class="bi bi-person"></i>
        <h5>Utilisateurs simples</h5>
        <h3>
         20
        </h3>
      </div>
    </div>
  </div>

  <!-- Recherche + bouton -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <input type="text" class="form-control w-50" id="searchInput" placeholder="🔍 Rechercher un utilisateur...">
    <a href="app.php?vue=create_utilisateur" class="btn btn-primary ms-3">
      <i class="bi bi-plus-circle"></i> Ajouter
    </a>
  </div>

  <!-- Tableau -->
  <div class="table-container mb-5">
    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Email</th>
          <th>Téléphone</th>
          <th>Adresse</th>
          <th>Password</th>
          <th>Rôle</th>
          <th>Options</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($utilisateur as $u): 
          $update = 'app.php?vue=update_utilisateur&key=' . $u->idgestionnaire;
          $delete = 'controller/gestionnaireController.php?action=delete&key=' . $u->idgestionnaire;
        ?>
        <tr>
          <td><?= htmlspecialchars($u->nom) ?></td>
          <td><?= htmlspecialchars($u->prenom) ?></td>
          <td><?= htmlspecialchars($u->email) ?></td>
          <td><?= htmlspecialchars($u->telephone) ?></td>
          <td><?= htmlspecialchars($u->adresse) ?></td>
          <td><?= htmlspecialchars($u->password) ?></td>
          <td><span class="badge bg-secondary"><?= htmlspecialchars($u->role) ?></span></td>
          <td>
            <a href="<?= $update ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
            <a href="<?= $delete ?>" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Timeline -->
  <div class="card-glass mt-4">
    <h4><i class="bi bi-clock-history"></i> Activités récentes</h4>
    <ul class="timeline mt-3">
      <li>Ajout d’un nouvel utilisateur : <strong>Marc T.</strong></li>
      <li>Suppression de l’utilisateur : <strong>Jean K.</strong></li>
      <li>Modification du rôle de <strong>Aline M.</strong> en <em>admin</em></li>
    </ul>
  </div>
</div>

<!-- Filtre JS -->
<script>
document.getElementById('searchInput').addEventListener('input', function () {
  const filter = this.value.toUpperCase();
  const rows = document.querySelectorAll('table tbody tr');

  rows.forEach(row => {
    const cells = row.getElementsByTagName('td');
    let visible = false;
    for (let i = 0; i < cells.length; i++) {
      if (cells[i].textContent.toUpperCase().includes(filter)) {
        visible = true;
        break;
      }
    }
    row.style.display = visible ? '' : 'none';
  });
});
</script>
