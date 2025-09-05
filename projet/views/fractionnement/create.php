<?php 
$produits = $produitdb->readAll();
$condis = $condidb->ReadAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Ajouter un conditionnement</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    /* Fond sombre et dégradé */
  
    /* Conteneur transparent et sombre */
    .form-container {
      max-width: 700px;
      margin: 3rem auto;
      background: rgba(30, 41, 59, 0.8); /* bleu foncé transparent */
      border-radius: 1rem;
      box-shadow: 0 0 20px rgba(59, 130, 246, 0.7);
      padding: 2.5rem 2rem;
      backdrop-filter: blur(8px);
      border: 1.5px solid rgba(99, 102, 241, 0.6);
      position: relative;
    }

    .form-title {
      font-weight: 700;
      font-size: 2rem;
      margin-bottom: 0.5rem;
      color: #bfdbfe;
      text-align: center;
      position: relative;
      z-index: 2;
    }

    .form-subtitle {
      font-weight: 400;
      font-size: 1rem;
      color: #a5b4fc;
      margin-bottom: 2rem;
      text-align: center;
      max-width: 500px;
      margin-left: auto;
      margin-right: auto;
    }

    label, .form-label {
      font-weight: 600;
      color: #93c5fd;
      letter-spacing: 0.5px;
      margin-bottom: 0.3rem;
      display: block;
    }

    .form-control, .form-select {
      border-radius: 0.7rem;
      border: 1.5px solid #3b82f6;
      background: rgba(255,255,255,0.1);
      color: #e0e7ff;
      font-size: 1.05rem;
      transition: background 0.3s, border-color 0.3s;
    }

    .form-control::placeholder {
      color: #93c5fdaa;
    }

    .form-control:focus, .form-select:focus {
      border-color: #60a5fa;
      background: rgba(255,255,255,0.2);
      box-shadow: 0 0 10px #60a5fa;
      color: #fff;
      outline: none;
    }

    .input-group-text {
      background: #3b82f6;
      border: none;
      color: white;
      font-weight: 600;
      border-radius: 0.7rem 0 0 0.7rem;
    }

    .btn-primary {
      background-color: #2563eb;
      border: none;
      border-radius: 0.7rem;
      font-weight: 600;
      padding: 0.6rem 1.3rem;
      transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #1d4ed8;
    }

    .btn-outline-danger {
      color: #ef4444;
      border-color: #ef4444;
      border-radius: 0.7rem;
      font-weight: 600;
      padding: 0.6rem 1.3rem;
    }

    .btn-outline-danger:hover {
      background-color: #ef4444;
      color: white;
    }

    /* Responsive */
    @media (max-width: 991px) {
      .form-container { padding: 1.5rem 1rem; }
    }

    /* Styles pour le select avec recherche */
    #searchInput {
      width: 100%;
      padding: 0.4rem 0.75rem;
      margin-bottom: 0.5rem;
      border-radius: 0.7rem;
      border: 1.5px solid #3b82f6;
      background: rgba(255,255,255,0.1);
      color: #e0e7ff;
      font-size: 1.05rem;
    }

    #searchInput::placeholder {
      color: #93c5fdaa;
    }
  </style>
</head>
<body>

<div class="form-container shadow">
  <form method="post" action="controller/fractionnementcontroller.php?action=create" style="position:relative;z-index:2;">
    <div class="text-center mb-3">
      <i class="bi bi-box-seam" style="font-size:3rem; color:#60a5fa;"></i>
      <div class="form-title">Ajouter un fractionnement</div>
      <div class="form-subtitle">
        Choisissez un produit, définissez son fractionnement et son prix unitaire. Ce formulaire vous permet de gérer efficacement vos stocks en fractionnant les produits.
      </div>
    </div>

    <!-- Recherche produit -->
    <label for="searchInput" class="form-label">Rechercher un produit</label>
    <input type="text" id="searchInput" placeholder="Tapez pour filtrer la liste..." autocomplete="off">

    <div class="mb-4">
      <label class="form-label" for="id_produit">Produit</label>
      <select class="form-select" id="id_produit" name="id_produit" required size="6" style="height:auto;">
        <option value="">Sélectionner un produit</option>
        <?php foreach ($produits as $p): ?>
          <option value="<?= htmlspecialchars($p->id_produit ) ?>">
            <?= htmlspecialchars($p->nom) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

 <label for="searchInputt" class="form-label">Rechercher un produit</label>
    <input type="text" id="searchInputt" placeholder="Tapez pour filtrer la liste..." autocomplete="off">

      <div class="mb-4">
      <label class="form-label" for="id_produit">Conditionnement</label>
      <select class="form-select" id="idcondi" name="idcondi" required size="6" style="height:auto;">
        <option value="">Sélectionner un produit</option>
        <?php foreach ($condis as $p): ?>
          <option value="<?= htmlspecialchars($p->idcondi) ?>">
            <?= htmlspecialchars($p->nom_conditionnement) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>



    <div class="mb-3">
      <label class="form-label" for="">Quantite Parent</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-grid-3x3-gap"></i></span>
        <input type="number" class="form-control" id="quantite_parent" name="quantite_parent" min="1" placeholder="Ex : 10" required>
      </div>
    </div>

    <!-- <div class="mb-3">
      <label class="form-label" for="prix_unitaire">Quantite Fils</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
        <input type="number" class="form-control" id="quantite_fils" name="quantite_fils" min="0" step="0.01" placeholder="Ex : 1500.00" required>
      </div>
    </div> -->

    <div class="d-flex justify-content-end gap-2 mt-4">
      <button type="reset" class="btn btn-outline-danger">
        <i class="bi bi-x-lg"></i> Annuler
      </button>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i> Valider le conditionnement
      </button>
    </div>
  </form>
</div>

<script>
  // Filtrer les options du select en fonction de la recherche
  const searchInput = document.getElementById('searchInput');
  const select = document.getElementById('id_produit');

  searchInput.addEventListener('input', function () {
    const filter = this.value.toLowerCase();
    const options = select.options;

    for (let i = 0; i < options.length; i++) {
      const text = options[i].text.toLowerCase();
      if (text.includes(filter) || options[i].value === "") {
        options[i].style.display = '';
      } else {
        options[i].style.display = 'none';
      }
    }
  });

    const searchInput = document.getElementById('searchInputt');
  const select = document.getElementById('idcondi');

  searchInput.addEventListener('input', function () {
    const filter = this.value.toLowerCase();
    const options = select.options;

    for (let i = 0; i < options.length; i++) {
      const text = options[i].text.toLowerCase();
      if (text.includes(filter) || options[i].value === "") {
        options[i].style.display = '';
      } else {
        options[i].style.display = 'none';
      }
    }
  });
</script>

</body>
</html>
