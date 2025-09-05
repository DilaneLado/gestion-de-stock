<!-- Bootstrap CSS + icônes -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
  .container {
    max-width: 650px;
    margin: auto;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 20px;
    padding: 30px 40px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(14px);
    border: 1px solid rgba(255, 255, 255, 0.08);
  }

  h2 {
    color: #fff;
    margin-bottom: 25px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.15);
    padding-bottom: 8px;
  }

  label, h2, .form-label {
    color: #eee !important;
  }

  .form-control {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.25);
    color: #ddd;
    transition: background-color 0.3s ease, border-color 0.3s ease;
  }

  .form-control:focus {
    background: rgba(255, 255, 255, 0.15);
    border-color: #4a90e2;
    color: #fff;
    box-shadow: 0 0 8px #4a90e2aa;
  }

  .form-control::placeholder {
    color: #bbb;
    opacity: 1;
  }

  a.btn-link {
    color: #bbb;
    font-weight: 500;
  }

  a.btn-link:hover {
    color: #4a90e2;
    text-decoration: underline;
  }

  .btn-primary {
    background-color: #4a90e2;
    border: none;
    transition: background-color 0.3s ease;
    box-shadow: 0 4px 12px rgba(74, 144, 226, 0.5);
  }

  .btn-primary:hover {
    background-color: #357ABD;
    box-shadow: 0 6px 16px rgba(53, 122, 189, 0.8);
  }

  /* Petit encart info */
  .info-box {
    background: rgba(74, 144, 226, 0.15);
    border-left: 4px solid #4a90e2;
    color: #cce4ff;
    padding: 15px 20px;
    margin-bottom: 25px;
    border-radius: 8px;
    font-size: 0.9rem;
    font-style: italic;
  }
</style>
<?php 
$idgestionnaire = $_GET['key'];

$user= $userdb->read($idgestionnaire);

?>
<div class="container mt-4">
  <a href="app.php?vue=utilisateur" class="btn btn-link mb-3">
    <i class="bi bi-arrow-left"></i> Retour à la liste des utilisateurs
  </a>

  <h2>Modifier un Utilisateur</h2>

  <div class="info-box">
    Modifiez les informations nécessaires puis cliquez sur Enregistrer.  
    Le mot de passe doit contenir au moins 8 caractères pour garantir la sécurité.
  </div>

  <form action="controller/gestionnaireController.php?action=update" method="POST" autocomplete="off">
    <input type="hidden" name="idgestionnaire" value="<?= htmlspecialchars($user->idgestionnaire) ?>">

    <div class="row mb-3">
      <div class="col-md-6">
        <label for="nom" class="form-label">Nom :</label>
        <input type="text" class="form-control" id="nom" name="nom" placeholder="Ex: Talla" value="<?= htmlspecialchars($user->nom) ?>" required>
      </div>
      <div class="col-md-6">
        <label for="prenom" class="form-label">Prénom :</label>
        <input type="text" class="form-control" id="prenom" name="prenom" placeholder="Ex: Lionel" value="<?= htmlspecialchars($user->prenom) ?>" required>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label for="email" class="form-label">Email :</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="exemple@mail.com" value="<?= htmlspecialchars($user->email) ?>" required>
      </div>
      <div class="col-md-6">
        <label for="telephone" class="form-label">Téléphone :</label>
        <input type="tel" class="form-control" id="telephone" name="telephone" placeholder="+237 6X XX XX XX" value="<?= htmlspecialchars($user->telephone) ?>" required>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label for="adresse" class="form-label">Adresse :</label>
        <input type="text" class="form-control" id="adresse" name="adresse" placeholder="Ville, quartier..." value="<?= htmlspecialchars($user->adresse) ?>" required>
      </div>
      <div class="col-md-6">
        <label for="password" class="form-label">Mot de passe :</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" minlength="8" required value="<?= htmlspecialchars($user->password) ?>">
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-md-6">
        <label for="role" class="form-label">Rôle :</label>
        <select class="form-select" id="role" name="role" required>
          <option value="" disabled>Sélectionner un rôle</option>
          <option value="admin" <?= $user->role == 'admin' ? 'selected' : '' ?>>Admin</option>
          <option value="utilisateur" <?= $user->role == 'utilisateur' ? 'selected' : '' ?>>Utilisateur</option>
        </select>
      </div>
    </div>

    <button type="submit" class="btn btn-primary w-100">Enregistrer</button>
  </form>
</div>
