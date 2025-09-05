<?php 
$commande = $commandedb->ReadCommande(); // Inclut idfournisseur, qte, pu, avance
$fournisseurs = $fournisseurdb->readAll();
?>

<div class="form-container shadow" style="max-width:900px; margin: auto;">
  <form method="post" action="controller/paiement_fournisseur.php?action=create" id="paymentForm" style="position:relative;z-index:2;">
    <div class="text-center mb-3">
      <i class="bi bi-box-seam" style="font-size:3rem; color:#60a5fa;"></i>
      <div class="form-title">Ajouter un Paiement Fournisseur</div>
    </div>

    <div class="d-flex justify-content-end m-5">
      <a href="app.php?vue=condi">Voir liste Paiements</a>
    </div>

    <label for="searchFournisseur" class="form-label">Rechercher un fournisseur</label>
    <input type="text" id="searchFournisseur" placeholder="Tapez pour filtrer la liste..." autocomplete="off" class="form-control mb-2">

    <div class="mb-4">
      <label class="form-label" for="idfournisseur">Fournisseur</label>
      <select class="form-select" name="idfournisseur" id="idfournisseur" required>
        <?php foreach ($fournisseurs as $f): ?>
          <option class="text-dark" value="<?= htmlspecialchars($f->idfournisseur) ?>">
            <?= htmlspecialchars($f->nom) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <label for="searchInput" class="form-label">Rechercher une commande</label>
    <input type="text" id="searchInput" placeholder="Tapez pour filtrer la liste..." autocomplete="off" class="form-control mb-2">

    <div class="mb-4">
      <label class="form-label" for="idcommande">Commandes</label>
      <select class="form-select" id="idcommande" name="idcommande[]" multiple required>
        <?php foreach ($commande as $p): ?>
          <option class="text-light"
                  value="<?= htmlspecialchars($p->idcommande) ?>"
                  data-qte="<?= htmlspecialchars($p->qte) ?>"
                  data-pu="<?= htmlspecialchars($p->pu) ?>"
                  data-fournisseur="<?= htmlspecialchars($p->idfournisseur) ?>"
                  data-avance="<?= htmlspecialchars($p->avance) ?>">
            <?= htmlspecialchars($p->nom_produit) . ' | Qte: ' . $p->qte . ' | PU: ' . $p->pu ?>
          </option>
        <?php endforeach; ?>
      </select>
      <small class="text-muted">Maintenez Ctrl ou Maj pour sélectionner plusieurs commandes.</small>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-3">
        <label class="form-label" for="avance_deja">Avance déjà versée</label>
        <input type="text" class="form-control" id="avance_deja" readonly>
      </div>
      <div class="col-md-3">
        <label class="form-label" for="montant_total">Montant total à payer</label>
        <input type="text" class="form-control" id="montant_total" readonly required>
      </div>
      <div class="col-md-3">
        <label class="form-label" for="montant_verser">Montant payé</label>
        <input type="number" class="form-control" id="montant_verser" name="montant_verser" required>
      </div>
      <div class="col-md-3">
        <label class="form-label" for="reste_paye">Reste à payer</label>
        <input type="text" class="form-control" id="reste_paye" readonly>
      </div>
    </div>

    <input type="hidden" name="type_paiement" id="type_paiement">

    <div class="d-flex justify-content-end gap-2 mt-4">
      <button type="reset" class="btn btn-outline-danger">
        <i class="bi bi-x-lg"></i> Annuler
      </button>
      <button type="submit" class="btn btn-primary" id="submitBtn">
        <i class="bi bi-check-lg"></i> Valider le paiement
      </button>
    </div>

    <div id="paymentError" class="alert alert-danger mt-3 d-none"></div>
  </form>
</div>

<script>
  const commandeSelect = document.getElementById('idcommande');
  const fournisseurSelect = document.getElementById('idfournisseur');
  const searchCommande = document.getElementById('searchInput');
  const searchFournisseur = document.getElementById('searchFournisseur');
  const montantTotalInput = document.getElementById('montant_total');
  const montantPayeInput = document.getElementById('montant_verser');
  const restePayeInput = document.getElementById('reste_paye');
  const avanceDejaInput = document.getElementById('avance_deja');
  const typePaiementInput = document.getElementById('type_paiement');
  const paymentForm = document.getElementById('paymentForm');
  const paymentError = document.getElementById('paymentError');
  const submitBtn = document.getElementById('submitBtn');

  const allCommandeOptions = Array.from(commandeSelect.options);
  const allFournisseurOptions = Array.from(fournisseurSelect.options).filter(opt => opt.value !== "");

  fournisseurSelect.addEventListener('change', () => {
    const selectedFournisseur = fournisseurSelect.value;
    commandeSelect.innerHTML = '';
    allCommandeOptions.forEach(option => {
      if (option.getAttribute('data-fournisseur') === selectedFournisseur) {
        commandeSelect.appendChild(option);
      }
    });
    montantTotalInput.value = '';
    montantPayeInput.value = '';
    restePayeInput.value = '';
    avanceDejaInput.value = '';
  });

  searchCommande.addEventListener('input', () => {
    const filter = searchCommande.value.toLowerCase();
    Array.from(commandeSelect.options).forEach(option => {
      option.style.display = option.text.toLowerCase().includes(filter) ? '' : 'none';
    });
  });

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

  commandeSelect.addEventListener('change', () => {
    let total = 0;
    let avance = 0;
    Array.from(commandeSelect.selectedOptions).forEach(option => {
      const qte = parseFloat(option.getAttribute('data-qte')) || 0;
      const pu = parseFloat(option.getAttribute('data-pu')) || 0;
      const av = parseFloat(option.getAttribute('data-avance')) || 0;
      total += qte * pu;
      avance += av;
    });
    const reste = total - avance;
    montantTotalInput.value = (reste > 0 ? reste : 0).toFixed(2);
    avanceDejaInput.value = avance.toFixed(2);
    montantPayeInput.value = '';
    restePayeInput.value = '';
    typePaiementInput.value = '';
    paymentError.classList.add('d-none');
    validatePayment();
  });

  montantPayeInput.addEventListener('input', validatePayment);

  paymentForm.addEventListener('submit', function(e) {
    if (!validatePayment()) {
      e.preventDefault();
    }
  });

  function validatePayment() {
    const total = parseFloat(montantTotalInput.value) || 0;
    const paye = parseFloat(montantPayeInput.value) || 0;
    const reste = total - paye;
    paymentError.classList.add('d-none');
    submitBtn.disabled = false;
    montantPayeInput.classList.remove('is-invalid');
    if (paye <= 0) {
      showError("Le montant versé doit être supérieur à zéro !");
      return false;
    }
    if (paye > total) {
      showError("Le montant versé ne peut pas dépasser le montant total !");
      return false;
    }
    if (paye >= total) {
      typePaiementInput.value = 'total';
      restePayeInput.value = '0';
    } else {
      typePaiementInput.value = 'partiel';
      restePayeInput.value = reste.toFixed(2);
    }
    return true;
  }

  function showError(message) {
    paymentError.textContent = message;
    paymentError.classList.remove('d-none');
    montantPayeInput.classList.add('is-invalid');
    submitBtn.disabled = true;
  }
</script>

<style>
  .is-invalid {
    border-color: #dc3545 !important;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
  }
</style>
