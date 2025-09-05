<?php 
$commande = $commandedb->ReadAll();
$fournisseurs = $fournisseurdb->readAll();

// var_dump($commande);

?>

<div class="form-container shadow" style="max-width:900px; margin: auto;">
  <form method="post" action="controller\livraisonfournisseurcontroller.php?action=create" style="position:relative;z-index:2;">
    <div class="text-center mb-3">
      <i class="bi bi-truck" style="font-size:3rem; color:#60a5fa;"></i>
      <div class="form-title">Ajouter une Livraison</div>
    </div>

    <div class="d-flex justify-content-end m-3">
      <a href="app.php?vue=livraisons">Voir les livraisons</a>
    </div>

    <!-- Recherche fournisseur -->
    <label for="searchFournisseur" class="form-label">Rechercher un fournisseur</label>
    <input type="text" id="searchFournisseur" placeholder="Tapez pour filtrer..." class="form-control mb-2">

    <div class="mb-4">
      <label class="form-label" for="idfournisseur">Fournisseur</label>
      <select class="form-select" name="idfournisseur" id="idfournisseur" required>
        <option value="">Sélectionner un fournisseur</option>
        <?php foreach ($fournisseurs as $f): ?>
          <option value="<?= htmlspecialchars($f->idfournisseur) ?>">
            <?= htmlspecialchars($f->nom) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Recherche commande -->
    <label for="searchInput" class="form-label">Rechercher une commande</label>
    <input type="text" id="searchInput" placeholder="Tapez pour filtrer..." class="form-control mb-2">

    <div class="mb-4">
      <label class="form-label" for="idcommande">Commandes</label>
      <select class="form-select" id="idcommande" name="idcommande[]" multiple required>
        <?php foreach ($commande as $p): ?>
          <option value="<?= htmlspecialchars($p->idcommande) ?>"
                  data-produit="<?= htmlspecialchars($p->id_produit) ?>"
                  data-qte="<?= htmlspecialchars($p->qte) ?>">
            <?= $p->nom . ' | Qte: ' . $p->qte ?>
          </option>
        <?php endforeach; ?>
      </select>
      <small class="text-muted">Ctrl ou Maj pour multiselect</small>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <label class="form-label">Quantité livrée</label>
        <input type="text" class="form-control" id="quantite_livree" name="quantite_livree" readonly required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Type Approvisionnement</label>
        <select class="form-select" id="type_appro" name="type_appro" required>
          <option value="" disabled selected>Sélectionner un type</option>
          <option value="avec paiement">Avec Paiement</option>
          <option value="sans paiement">Sans Paiement</option>
        </select>
      </div>
    </div>

    <input type="hidden" name="type_livraison" id="type_livraison">
    <input type="hidden" name="statut" id="statut_livraison">
    <input type="hidden" name="id_produit" id="id_produit">

    <div class="d-flex justify-content-end gap-2 mt-4">
      <button type="reset" class="btn btn-outline-danger">Annuler</button>
      <button type="submit" class="btn btn-primary">Valider la livraison</button>
    </div>
  </form>
</div>

<script>
  const fournisseurSelect = document.getElementById('idfournisseur');
  const commandeSelect = document.getElementById('idcommande');
  const searchFournisseur = document.getElementById('searchFournisseur');
  const searchCommande = document.getElementById('searchInput');
  const quantiteLivree = document.getElementById('quantite_livree');
  const typeLivraison = document.getElementById('type_livraison');
  const statutLivraison = document.getElementById('statut_livraison');
  const idProduitInput = document.getElementById('id_produit');

  const allFournisseurs = Array.from(fournisseurSelect.options);
  const allCommandes = Array.from(commandeSelect.options);

  searchFournisseur.addEventListener('input', () => {
    const filter = searchFournisseur.value.toLowerCase();
    fournisseurSelect.innerHTML = '<option value="">Sélectionner un fournisseur</option>';
    allFournisseurs.forEach(opt => {
      if (opt.text.toLowerCase().includes(filter)) {
        fournisseurSelect.appendChild(opt);
      }
    });
  });

  searchCommande.addEventListener('input', () => {
    const filter = searchCommande.value.toLowerCase();
    commandeSelect.innerHTML = '';
    allCommandes.forEach(opt => {
      if (opt.text.toLowerCase().includes(filter)) {
        commandeSelect.appendChild(opt);
      }
    });
  });

  commandeSelect.addEventListener('change', () => {
    const selected = Array.from(commandeSelect.selectedOptions);
    let total = 0;
    selected.forEach(opt => {
      total += parseFloat(opt.getAttribute('data-qte')) || 0;
    });
    quantiteLivree.value = total;

    // On suppose que la commande est pour un seul produit ici
    if (selected.length === 1) {
      idProduitInput.value = selected[0].getAttribute('data-produit');
    }

    // Logique statut
    const qteCommandee = total; // exemple
    const qteLivree = total;

    if (qteLivree >= qteCommandee) {
      typeLivraison.value = 'total';
      statutLivraison.value = 'validée';
    } else {
      typeLivraison.value = 'partiel';
      statutLivraison.value = 'en attente';
    }
  });
</script>
