<?php 
$produits = $produitdb->readAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Ajouter un Achat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    /* Ton style inchangé */
    .form-container {
      max-width: 900px;
      background: rgba(30, 41, 59, 0.3);
      border-radius: 1rem;
      box-shadow: 0 0 30px rgba(59, 130, 246, 0.6);
      padding: 2.5rem 3rem;
      backdrop-filter: blur(12px);
      border: 1.5px solid rgba(99, 102, 241, 0.4);
      margin: auto;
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
  </style>

  <script>
    // Prix unitaire par produit (id_produit => prix_unitaire)
    const prixProduits = {
      <?php 
        foreach ($produits as $p) {
            echo json_encode($p->id_produit) . ':' . json_encode((float)$p->prix_unitaire) . ",";
        }
      ?>
    };
  </script>
</head>
<body>

<div class="form-container shadow">
  <form method="post" action="controller/achatcontroller.php?action=create" style="position:relative;z-index:2;">
    <div class="text-center mb-4">
      <i class="bi bi-cart4" style="font-size:3rem; color:#60a5fa;"></i>
      <div class="form-title">Ajouter un Achat</div>
    </div>

    <!-- Infos Client -->
    <h5 class="mb-3 text-light">Informations Client</h5>
    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <label for="nom_client" class="form-label">Nom complet</label>
        <input type="text" id="nom_client" name="nom_client" class="form-control" placeholder="Nom complet" required>
      </div>
      <div class="col-md-6">
        <label for="email_client" class="form-label">Email</label>
        <input type="email" id="email_client" name="email_client" class="form-control" placeholder="Email" required>
      </div>
      <div class="col-md-6">
        <label for="adresse_client" class="form-label">Adresse</label>
        <input type="text" id="adresse_client" name="adresse_client" class="form-control" placeholder="Adresse complète" required>
      </div>
      <div class="col-md-6">
        <label for="telephone_client" class="form-label">Téléphone</label>
        <input type="text" id="telephone_client" name="telephone_client" class="form-control" placeholder="Téléphone" required>
      </div>
    </div>

    <!-- Date + Type Paiement -->
    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <label for="date_achat" class="form-label">Date d'achat</label>
        <input type="date" id="date_achat" name="date_achat" class="form-control" value="<?= date('Y-m-d') ?>" required>
      </div>
      <div class="col-md-6">
        <label for="type_paiement" class="form-label">Type de paiement</label>
        <select id="type_paiement" name="type_paiement" class="form-select" required>
          <option value="total">Total</option>
          <option value="partiel">Partiel</option>
        </select>
      </div>
    </div>

    <!-- Produits avec quantités -->
    <h5 class="mb-3 text-light">Produits</h5>
    <div id="produits-container" class="mb-3">
      <div class="row g-2 align-items-center produit-item mb-2">
        <div class="col-md-8">
          <select name="id_produit[]" class="form-select" required>
            <option value="">-- Choisir un produit --</option>
            <?php foreach ($produits as $p): ?>
              <option class="text-dark" value="<?= htmlspecialchars($p->id_produit) ?>">
                <?= htmlspecialchars($p->nom) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <input type="number" name="quantite[]" class="form-control" min="1" placeholder="Quantité" required>
        </div>
      </div>
    </div>

    <button type="button" id="addProduitBtn" class="btn btn-outline-primary mb-4">
      <i class="bi bi-plus-lg"></i> Ajouter un produit
    </button>

    <!-- Montant total calculé -->
    <div class="mb-4">
      <label for="montant_total" class="form-label">Montant total (€)</label>
      <input type="text" id="montant_total" name="montant_total" class="form-control" readonly value="0">
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
      <button type="reset" class="btn btn-outline-danger">
        <i class="bi bi-x-lg"></i> Annuler
      </button>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i> Valider l'achat
      </button>
    </div>
  </form>
</div>

<script>
  const addProduitBtn = document.getElementById('addProduitBtn');
  const produitsContainer = document.getElementById('produits-container');

  function calculerMontantTotal() {
    let total = 0;
    const produitItems = produitsContainer.querySelectorAll('.produit-item');

    produitItems.forEach(item => {
      const selectProduit = item.querySelector('select[name="id_produit[]"]');
      const inputQuantite = item.querySelector('input[name="quantite[]"]');

      const idProduit = selectProduit.value;
      const quantite = parseInt(inputQuantite.value) || 0;

      if (idProduit && quantite > 0 && prixProduits[idProduit]) {
        total += quantite * prixProduits[idProduit];
      }
    });

    document.getElementById('montant_total').value = total.toFixed(2);
  }

  produitsContainer.addEventListener('input', (e) => {
    if (
      e.target.matches('select[name="id_produit[]"]') || 
      e.target.matches('input[name="quantite[]"]')
    ) {
      calculerMontantTotal();
    }
  });

  addProduitBtn.addEventListener('click', () => {
    const div = document.createElement('div');
    div.classList.add('row', 'g-2', 'align-items-center', 'produit-item', 'mb-2');
    div.innerHTML = `
      <div class="col-md-8">
        <select name="id_produit[]" class="form-select" required>
          <option value="">-- Choisir un produit --</option>
          <?php foreach ($produits as $p): ?>
            <option class="text-dark" value="<?= htmlspecialchars($p->id_produit) ?>"><?= htmlspecialchars($p->nom) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <input type="number" name="quantite[]" class="form-control" min="1" placeholder="Quantité" required>
      </div>
    `;
    produitsContainer.appendChild(div);
    calculerMontantTotal();
  });

  // Calcul initial au chargement
  calculerMontantTotal();
</script>

</body>
</html>
