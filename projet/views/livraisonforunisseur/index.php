
<?php
$paiments = $livraisonfournidb->ReadDetailsFournisseur(); // nouvelle méthode détaillée
$dernierFournisseur = null;



?>

<div class="dashboard-section" style="width: 95%; max-width: 1400px; padding: 0 20px; margin: 2rem auto; color: #bfdbfe; font-family: Arial, sans-serif;">

  <h1 style="margin: 0; font-size: 2.8rem; font-weight: 700; text-align: center; text-shadow: 0 2px 6px rgba(0,0,0,0.3);">
    Gestion des Livraisons fournisseur
  </h1>
  <p style="text-align: center; margin-top: 0.6rem; font-size: 1.2rem; color: #93c5fd; text-shadow: 0 1px 3px rgba(0,0,0,0.2);">
    Retrouvez ici la liste des livraison effectués par fournisseur.
  </p>

  <div style="text-align:center; margin-bottom: 1.5rem;">
    <a href="app.php?vue=create_livraison_fournisseur" style="color: #60a5fa; font-weight: 600; text-decoration: underline; cursor: pointer; font-size: 1.1rem;">
      Aller à la page complète d'ajout &rarr;
    </a>
  </div>

  <input type="text" id="searchTable" placeholder="Rechercher..." style="width: 100%; padding: 0.75rem 1rem; margin-bottom: 1.5rem; border-radius: 0.6rem; border: 2px solid #3b82f6; background: rgba(255,255,255,0.12); color: #e0e7ff; font-size: 1.1rem; outline: none; transition: border-color 0.3s, box-shadow 0.3s; box-shadow: 0 0 5px rgba(59,130,246,0.5);" onfocus="this.style.borderColor='#60a5fa'; this.style.boxShadow='0 0 8px #60a5fa';" onblur="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 5px rgba(59,130,246,0.5)';"/>

  <table class="table table-dark table-hover table-bordered" style="backdrop-filter: blur(8px); background: rgba(30,41,59,0.7); border-color: #60a5fa; width: 100%; border-radius: 8px; overflow: hidden;">
    <thead>
      <tr style="color:#bfdbfe;">
        <th>Produit</th>
        <th>Quantité</th>
        <th>quantite_livree</th>
        <th>Reste a Livre</th>
        <th>Montant Payé</th>
        <th>Statut</th>
        <th>Type Livraison</th>
        <th>Type Approvisionnement</th>
         <th>Date Reception</th>
         <th>Opition</th>
      
      </tr>
    </thead>
    <tbody id="tableBody">
   <?php foreach ($paiments as $u): 
    if ($u->idfournisseur !== $dernierFournisseur):
      $facture = 'controller\livraisonfournisseurcontroller.php?action=facture&idfournisseur=' . $u->idfournisseur;
      $dernierFournisseur = $u->idfournisseur; ?>
      <tr style="background:#1e293b; color:#60a5fa;">
        <td colspan="9">
          <strong>Fournisseur :</strong> <?= htmlspecialchars($u->prenom) ?> |
          <strong>Adresse :</strong> <?= htmlspecialchars($u->adresse) ?>
          <a href="<?= $facture ?>" target="_blank" style="margin-left:20px; color:#60a5fa; text-decoration:underline;">
            🖨️ Imprimer la facture
          </a>
        </td>
      </tr>
  <?php endif; ?>
      <tr style="color:#e0e7ff;">
        <td><?= htmlspecialchars($u->nom_produit ?? '') ?></td>
          <td><?= htmlspecialchars($u->qte ?? '') ?></td>
           <td><?= htmlspecialchars($u->quantite_livree ?? '') ?> </td>
        <td><?= htmlspecialchars($u->qte - $u->quantite_livree ?? '') ?></td>
        <td><?= htmlspecialchars($u->qte * $u->pu) ?>FCFA</td>
        <td><?= htmlspecialchars($u->statut ?? '') ?></td>
        <td><?= htmlspecialchars($u->type_livraison ?? '') ?></td>
         <td><?= $u->type_appro ?> </td>
        <td><?= $u->date_reception ?> </td>
        <td>
          <?php if ($u->type_livraison == 'partiel'): ?>
            <a href="app.php?vue=complete_paiement&key=<?= $u->idlivre ?>" style="color:#22c55e;">Compléter</a>
          <?php else: ?>
            <span style="color:#9ca3af;">Livre</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p style="color:#93c5fd; font-size: 0.9rem; margin-top: 1rem; text-align:center;">
    Vous pouvez rechercher par produit, fournisseur, statut...
  </p>
</div>

<script>
  const searchInput = document.getElementById('searchTable');
  const tableBody = document.getElementById('tableBody');

  searchInput.addEventListener('input', function () {
    const filter = this.value.toLowerCase();
    const rows = tableBody.getElementsByTagName('tr');

    for (let row of rows) {
      const cellsText = Array.from(row.cells).map(td => td.textContent.toLowerCase()).join(' ');
      row.style.display = cellsText.includes(filter) ? '' : 'none';
    }
  });
</script>

