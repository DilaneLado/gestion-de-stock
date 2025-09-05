<?php 
$produits = $produitdb->readAll(); // récupère id_produit et nom
?>

<div class="form-container shadow">
    <form class="form-dynamique" id="commandeForm" method="post" action="controller/commandeController.php?action=create">
        <div class="text-center mb-4">
            <i class="bi bi-cart-plus" style="font-size:2rem;color:#274472"></i>
            <div class="form-title">Passer une commande</div>
        </div>

        <div id="produitsContainer">
            <div class="row align-items-end produit-row mb-3">
                <div class="col-md-4">
                    <label class="form-label" for="id_produit_0">Produit</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
                        <select class="form-select" id="id_produit_0" name="id_produit[]" required>
                            <option value="">Sélectionner un produit</option>
                            <?php foreach ($produits as $p): ?>
                                <option value="<?= htmlspecialchars($p->id_produit) ?>">
                                    <?= htmlspecialchars($p->nom) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="qte_0">Quantité</label>
                    <input type="number" class="form-control" id="qte_0" name="qte[]" min="1" required placeholder="Qté">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="pu_0">Prix unitaire</label>
                    <input type="number" step="0.01" class="form-control" id="pu_0" name="pu[]" min="0" required placeholder="Prix">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger btn-remove-produit d-none">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <button type="button" class="btn btn-outline-primary" id="addProduit">
                <i class="bi bi-plus-lg"></i> Ajouter un produit
            </button>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="reset" class="btn btn-outline-danger">
                <i class="bi bi-x-lg"></i> Annuler
            </button>
            <input type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Valider la commande
            
        </div>
    </form>
</div>

<script>
const produits = <?= json_encode(array_map(fn($p) => [
    'id_produit' => $p->id_produit,
    'nom'        => $p->nom
], $produits)) ?>;

let produitIndex = 1;

document.getElementById('addProduit').onclick = function() {
    const container = document.getElementById('produitsContainer');
    const row = document.createElement('div');
    row.className = 'row align-items-end produit-row mb-3';

    // Génère uniquement le nom du produit
    let options = `<option value="">Sélectionner un produit</option>`;
    produits.forEach(p => {
        options += `<option value="${p.id_produit}">${p.nom}</option>`;
    });

    row.innerHTML = `
        <div class="col-md-4">
            <label class="form-label" for="id_produit_${produitIndex}">Produit</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
                <select class="form-select" id="id_produit_${produitIndex}" name="id_produit[]" required>
                    ${options}
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="qte_${produitIndex}">Quantité</label>
            <input type="number" class="form-control" id="qte_${produitIndex}" name="qte[]" min="1" required placeholder="Qté">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="pu_${produitIndex}">Prix unitaire</label>
            <input type="number" step="0.01" class="form-control" id="pu_${produitIndex}" name="pu[]" min="0" required placeholder="Prix">
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-outline-danger btn-remove-produit">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    `;

    container.appendChild(row);
    updateRemoveButtons();
    produitIndex++;
};

function updateRemoveButtons() {
    const rows = document.querySelectorAll('.produit-row');
    rows.forEach(row => {
        const btn = row.querySelector('.btn-remove-produit');
        btn.classList.toggle('d-none', rows.length === 1);
        btn.onclick = () => {
            row.remove();
            updateRemoveButtons();
        };
    });
}
updateRemoveButtons();
</script>
