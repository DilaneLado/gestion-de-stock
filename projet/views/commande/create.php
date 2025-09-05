<?php 
$produits = $produitdb->readAll();
$fournisseurs = $fournisseurdb->readAll();
?>

<div class="form-container shadow" style="max-width: 950px; margin: auto;">
  <form method="post" action="controller/commandeController.php?action=create" style="position:relative;z-index:2;">
    <div class="text-center mb-4">
      <i class="bi bi-cart-plus" style="font-size:3rem; color:#60a5fa;"></i>
      <div class="form-title">Créer un Bon de Commande</div>
    </div>
  <div class="mb-4">
      <label class="form-label" for="idfournisseur">Fournisseur</label>
      <select class="form-select" name="idfournisseur" id="idfournisseur" required>
        <?php foreach ($fournisseurs as $f): ?>
          <option   style="background-color:black;color:white;" value="<?= htmlspecialchars($f->idfournisseur) ?>">
            <?= htmlspecialchars($f->nom) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div id="panierContainer">
      <div class="produit-item row g-3 mb-4 border-bottom pb-3">
        <div class="col-md-5">
          <label class="form-label">Produit</label>
          <select class="form-select text-light" name="id_produit[]" required>
          
            <?php foreach ($produits as $p): ?>
              <option class="text-light" value="<?= htmlspecialchars($p->id_produit) ?>">
                <?= htmlspecialchars($p->nom) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label">Quantité</label>
          <input type="number" class="form-control" name="qte[]" min="1" placeholder="Ex : 5" required>
        </div>

        <div class="col-md-3">
          <label class="form-label">Prix unitaire</label>
          <input type="number" class="form-control" name="pu[]" min="0" step="0.01" placeholder="Ex : 1000" required>
        </div>

        <div class="col-md-1 d-flex align-items-end">
          <button type="button" class="btn btn-outline-danger remove-item" title="Supprimer">
            <i class="bi bi-trash"></i>
          </button>
        </div>
      </div>
    </div>

    <div class="mb-4">
      <button type="button" class="btn btn-outline-primary" id="addProduit">
        <i class="bi bi-plus-circle"></i> Ajouter un produit
      </button>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-3">
      <button type="reset" class="btn btn-outline-danger">
        <i class="bi bi-x-lg"></i> Annuler
      </button>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i> Valider la commande
      </button>
    </div>
  </form>
</div>
<script>
  document.getElementById('addProduit').addEventListener('click', function () {
    const container = document.getElementById('panierContainer');
    const items = container.querySelectorAll('.produit-item');
    const first = items[0];

    const clone = first.cloneNode(true);

    // Réinitialise les champs
    clone.querySelectorAll('select, input').forEach(el => {
      el.value = '';
    });

    container.appendChild(clone);
  });

  // Gestion de la suppression
  document.addEventListener('click', function (e) {
    if (e.target.closest('.remove-item')) {
      const item = e.target.closest('.produit-item');
      const container = document.getElementById('panierContainer');
      if (container.querySelectorAll('.produit-item').length > 1) {
        item.remove();
      }
    }
  });
</script>
