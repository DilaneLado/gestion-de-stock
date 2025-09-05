<?php 
$produits = $produitdb->readAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Ajouter un conditionnement</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
 

    /* Conteneur transparent et flouté */
    .form-container {
      width: 900px;
      background: rgba(30, 41, 59, 0.3); /* transparent plus léger */
      border-radius: 1rem;
      box-shadow: 0 0 30px rgba(59, 130, 246, 0.6);
      padding: 2.5rem 3rem;
      backdrop-filter: blur(12px);
      border: 1.5px solid rgba(99, 102, 241, 0.4);
      position: relative;
    }

    .form-title {
      font-weight: 700;
      font-size: 2.2rem;
      margin-bottom: 0.3rem;
      color: #bfdbfe;
      text-align: center;
      position: relative;
      z-index: 2;
    }

    .form-subtitle {
      font-weight: 400;
      font-size: 1.1rem;
      color: #a5b4fc;
      margin-bottom: 2.5rem;
      text-align: center;
      max-width: 700px;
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
      .form-container { 
        width: 100%;
        padding: 1.5rem 1rem; 
      }
      .row.g-3 > div {
        flex: 0 0 100% !important;
        max-width: 100% !important;
      }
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

<?php 
$produits = $produitdb->readAll();
?>




<div class="form-container shadow" style="max-width:900px; margin: auto;">
  <form method="post" action="controller/conditionnementcontroller.php?action=create" style="position:relative;z-index:2;">
    <div class="text-center mb-3">
      <i class="bi bi-box-seam" style="font-size:3rem; color:#60a5fa;"></i>
      <div class="form-title">Ajouter un Conditionnement</div>
      <!-- <div class="form-subtitle">
        Choisissez un produit, définissez son conditionnement et son prix unitaire. Ce formulaire vous permet de gérer efficacement vos stocks en fractionnant les produits.
      </div> -->
    </div>


   <div class="d-flex justify-content-end m-5">
  <a href="app.php?vue=condi" class="">Voir liste produit</a>
</div>

    <!-- Recherche produit -->
    <label for="searchInput" class="form-label">Rechercher un produit</label>
    <input type="text" id="searchInput" placeholder="Tapez pour filtrer la liste..." autocomplete="off" class="form-control mb-2">

    <div class="mb-4">
      <label class="form-label" for="id_produit">Produit</label>
      <select class="form-select " id="id_produit" name="id_produit" required>
       
        <?php foreach ($produits as $p): ?>
          <option  class="text-dark" value="<?= htmlspecialchars($p->id_produit) ?>">
            <?= htmlspecialchars($p->nom) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Tes autres champs ici... -->
    <!-- Exemple rapide -->
    <div class="row g-3 mb-3 align-items-end">
      <div class="col-md-8">
        <label class="form-label" for="nom_conditionnement">Nom conditionnement</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-box"></i></span>
          <input type="text" class="form-control" id="nom_conditionnement" name="nom_conditionnement" placeholder="Ex : Carton, Paquet..." required>
        </div>
      </div>

      <div class="col-md-4">
        <label class="form-label" for="unite">Unité</label>
        <select name="unite" id="unite" class="form-select" required>
          <option class="text-dark">-- Choisir une unité --</option>
          <option  class="text-dark" value="pièce">Pièce</option>
          <option  class="text-dark" value="kg">Kilogramme (kg)</option>
          <option class="text-dark" value="g">Gramme (g)</option>
          <option class="text-dark" value="litre">Litre (L)</option>
          <option class="text-dark" value="ml">Millilitre (mL)</option>
          <option class="text-dark" value="mètre">Mètre (m)</option>
          <option class="text-dark" value="paquet">Paquet</option>
          <option class="text-dark" value="boîte">Boîte</option>
          <option class="text-dark" value="sachet">Sachet</option>
        </select>
      </div>
    </div>

    <div class="row g-3 mb-3 align-items-end">
      <div class="col-md-6">
        <label class="form-label" for="capacite">Capacité</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-grid-3x3-gap"></i></span>
          <input type="number" class="form-control" id="capacite" name="capacite" min="1" placeholder="Ex : 10" required>
        </div>
      </div>

      <div class="col-md-6">
        <label class="form-label" for="prix_unitaire">Prix unitaire</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
          <input type="number" class="form-control" id="prix_unitaire" name="prix_unitaire" min="0" step="0.01" placeholder="Ex : 1500.00" required>
        </div>
      </div>
    </div>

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
  const searchInput = document.getElementById('searchInput');
  const select = document.getElementById('id_produit');
  
  // Sauvegarde des options originales (hors option vide)
  const allOptions = Array.from(select.options).filter(opt => opt.value !== "");

  searchInput.addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    
    // Vider le select sauf option vide (remettre la première option)
    select.innerHTML = '';
    const emptyOption = document.createElement('option');
    emptyOption.value = '';
    emptyOption.textContent = 'Sélectionner un produit';
    select.appendChild(emptyOption);

    // Ajouter uniquement les options correspondant au filtre
    allOptions.forEach(option => {
      if (option.text.toLowerCase().includes(filter)) {
        select.appendChild(option);
      }
    });

    // Remettre à zéro la sélection
    select.value = '';
  });
</script>



