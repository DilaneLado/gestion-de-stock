<?php 
$idpaiement_fournisseur = $_GET['key'];
$paiement = $paimentdb->Read($idpaiement_fournisseur);
$commande = $commandedb->ReadAll();
$fournisseurs = $fournisseurdb->readAll();

// Séparer les idcommande sélectionnés en tableau
$ids_commande = explode(',', $paiement->idcommande);
?>

<div class="form-container shadow" style="max-width:900px; margin: auto;">
  <form method="post" action="controller/paiement_fournisseur.php?action=update" style="position:relative;z-index:2;">
    <div class="text-center mb-3">
      <i class="bi bi-box-seam" style="font-size:3rem; color:#60a5fa;"></i>
      <div class="form-title">Modifier le Paiement Fournisseur</div>
    </div>

    <div class="d-flex justify-content-end m-5">
      <a href="app.php?vue=paiement_fournisseur">Voir liste Paiements</a>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <label class="form-label">ID</label>
        <input type="text" class="form-control" name="idpaiement_fournisseur" value="<?= $paiement->idpaiement_fournisseur ?>" readonly required>
      </div>
    </div>

    <!-- Recherche fournisseur -->
    <label for="searchFournisseur" class="form-label">Rechercher un fournisseur</label>
    <input type="text" id="searchFournisseur" placeholder="Tapez pour filtrer la liste..." autocomplete="off" class="form-control mb-2">

    <!-- Sélection fournisseur -->
    <div class="mb-4">
      <label class="form-label" for="idfournisseur">Fournisseur</label>
      <select class="form-select" name="idfournisseur" id="idfournisseur" required>
        <option value="">Sélectionner un fournisseur</option>
        <?php foreach ($fournisseurs as $f): ?>
          <option value="<?= htmlspecialchars($f->idfournisseur) ?>"
            <?= ($f->idfournisseur == $paiement->idfournisseur) ? 'selected' : '' ?>>
            <?= htmlspecialchars($f->nom) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Recherche commande -->
    <label for="searchInput" class="form-label">Rechercher une commande</label>
    <input type="text" id="searchInput" placeholder="Tapez pour filtrer la liste..." autocomplete="off" class="form-control mb-2">

    <!-- Liste des commandes (multiple) -->
    <div class="mb-4">
      <label class="form-label" for="idcommande">Commandes</label>
      <select class="form-select" id="idcommande" name="idcommande[]" multiple required>
        <?php foreach ($commande as $p): ?>
          <option class="text-dark"
                  value="<?= htmlspecialchars($p->idcommande) ?>"
                  data-qte="<?= htmlspecialchars($p->qte) ?>"
                  data-pu="<?= htmlspecialchars($p->pu) ?>"
                  <?= in_array($p->idcommande, $ids_commande) ? 'selected' : '' ?>>
            <?= $p->nom . ' | Qte: ' . $p->qte . ' | PU: ' . $p->pu ?>
          </option>
        <?php endforeach; ?>
      </select>
      <small class="text-muted">Maintenez Ctrl ou Maj pour sélectionner plusieurs commandes.</small>
    </div>

    <!-- Montants -->
    <div class="row g-3 mb-3">
      <div class="col-md-4">
        <label class="form-label" for="montant_total">Montant total</label>
        <input type="text" class="form-control" id="montant_total"  readonly required>
      </div>

      <div class="col-md-4">
        <label class="form-label" for="montant_paye">Montant payé</label>
        <input type="number" class="form-control" id="montant_paye" name="montant" value="<?= htmlspecialchars($paiement->montant) ?>" required>
      </div>

      <div class="col-md-4">
        <label class="form-label" for="reste_paye">Reste à payer</label>
        <input type="text" class="form-control" id="reste_paye" name="reste_paye" readonly>
      </div>
    </div>

    <!-- Type de paiement -->
    <input type="hidden" name="type_paiement" id="type_paiement">

    <!-- Boutons -->
    <div class="d-flex justify-content-end gap-2 mt-4">
      <button type="reset" class="btn btn-outline-danger">
        <i class="bi bi-x-lg"></i> Annuler
      </button>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i> Valider la modification
      </button>
    </div>
  </form>
</div>

<!-- JS Logic -->
<script>
  const commandeSelect = document.getElementById('idcommande');
  const fournisseurSelect = document.getElementById('idfournisseur');
  const searchCommande = document.getElementById('searchInput');
  const searchFournisseur = document.getElementById('searchFournisseur');

  const montantTotalInput = document.getElementById('montant_total');
  const montantPayeInput = document.getElementById('montant_paye');
  const restePayeInput = document.getElementById('reste_paye');
  const typePaiementInput = document.getElementById('type_paiement');

  const allCommandeOptions = Array.from(commandeSelect.options);
  const allFournisseurOptions = Array.from(fournisseurSelect.options).filter(opt => opt.value !== "");

  // Filtrage commandes
  searchCommande.addEventListener('input', () => {
    const filter = searchCommande.value.toLowerCase();
    commandeSelect.innerHTML = '';
    allCommandeOptions.forEach(option => {
      if (option.text.toLowerCase().includes(filter)) {
        commandeSelect.appendChild(option);
      }
    });
  });

  // Filtrage fournisseurs
  searchFournisseur.addEventListener('input', () => {
    const filter = searchFournisseur.value.toLowerCase();
    fournisseurSelect.innerHTML = '';
    const defaultOption = document.createElement('option');
    defaultOption.value = '';
    defaultOption.textContent = 'Sélectionner un fournisseur';
    fournisseurSelect.appendChild(defaultOption);

    allFournisseurOptions.forEach(option => {
      if (option.text.toLowerCase().includes(filter)) {
        fournisseurSelect.appendChild(option);
      }
    });
  });

  // Calcul automatique montant total
  function calculerMontantTotal() {
    let total = 0;
    Array.from(commandeSelect.selectedOptions).forEach(option => {
      const qte = parseFloat(option.getAttribute('data-qte')) || 0;
      const pu = parseFloat(option.getAttribute('data-pu')) || 0;
      total += qte * pu;
    });
    montantTotalInput.value = total.toFixed(2);
    calculerRestePaye();
  }

  // Calcul reste à payer et type paiement
  function calculerRestePaye() {
    const total = parseFloat(montantTotalInput.value) || 0;
    const paye = parseFloat(montantPayeInput.value) || 0;
    const reste = total - paye;

    if (paye >= total) {
      typePaiementInput.value = 'total';
      restePayeInput.value = '0';
    } else {
      typePaiementInput.value = 'partiel';
      restePayeInput.value = reste.toFixed(2);
    }
  }

  commandeSelect.addEventListener('change', calculerMontantTotal);
  montantPayeInput.addEventListener('input', calculerRestePaye);

  // Lancer automatiquement le calcul si commandes déjà sélectionnées
  window.addEventListener('DOMContentLoaded', () => {
    if (Array.from(commandeSelect.selectedOptions).length > 0) {
      calculerMontantTotal();
    }
  });
</script>
