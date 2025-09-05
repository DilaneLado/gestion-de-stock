
<?php
$paiments = $commandedb->ReadDetailsCommande(); // nouvelle méthode détaillée
$dernierFournisseur = null;
?>

<div class="dashboard-section" style="width: 95%; max-width: 1400px; padding: 0 20px; margin: 2rem auto; color: #bfdbfe; font-family: Arial, sans-serif;">

  <h1 style="margin: 0; font-size: 2.8rem; font-weight: 700; text-align: center; text-shadow: 0 2px 6px rgba(0,0,0,0.3);">
    Gestion des Commande
  </h1>
  <p style="text-align: center; margin-top: 0.6rem; font-size: 1.2rem; color: #93c5fd; text-shadow: 0 1px 3px rgba(0,0,0,0.2);">
    Retrouvez ici la liste des commande effectués par fournisseur.
  </p>

  <div style="text-align:center; margin-bottom: 1.5rem;">
    <a href="app.php?vue=create_commande" style="color: #60a5fa; font-weight: 600; text-decoration: underline; cursor: pointer; font-size: 1.1rem;">
      Aller à la page complète d'ajout &rarr;
    </a>
  </div>




  <input type="text" id="searchTable" placeholder="Rechercher..." style="width: 100%; padding: 0.75rem 1rem; margin-bottom: 1.5rem; border-radius: 0.6rem; border: 2px solid #3b82f6; background: rgba(255,255,255,0.12); color: #e0e7ff; font-size: 1.1rem; outline: none; transition: border-color 0.3s, box-shadow 0.3s; box-shadow: 0 0 5px rgba(59,130,246,0.5);" onfocus="this.style.borderColor='#60a5fa'; this.style.boxShadow='0 0 8px #60a5fa';" onblur="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 5px rgba(59,130,246,0.5)';"/>

  <table class="table table-dark table-hover table-bordered" style="backdrop-filter: blur(8px); background: rgba(30,41,59,0.7); border-color: #60a5fa; width: 100%; border-radius: 8px; overflow: hidden;">
    <thead>
      <tr style="color:#bfdbfe;">
         <th>Produit</th>
        <th>Quantité</th>
        <th>Prix Unitaire</th>
        <th>Date</th>
        <th>Statut</th>
        <th>Options</th>
      </tr>
    </thead>
    <tbody id="tableBody">
   <?php foreach ($paiments as $u): 
    if ($u->idfournisseur !== $dernierFournisseur):
      $facture = 'controller/commandeController.php?action=facture&idfournisseur=' . $u->idfournisseur;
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
        <td><?= htmlspecialchars($u->nom_produit) ?></td>
        <td><?= htmlspecialchars($u->qte) ?></td>
        <td><?= number_format($u->pu, 2, ',', ' ') ?> FCFA</td>
        <td><?= htmlspecialchars($u->date) ?></td>
        <td>
          <?php
            $color = match ($u->statut) {
              'en attente' => '#fbbf24',
              'partielle' => '#3b82f6',
              'livrée'    => '#22c55e',
              default     => '#e5e7eb'
            };
          ?>
          <span style="background: <?= $color ?>; color: #1e293b; padding: 4px 10px; border-radius: 0.6rem; font-weight: bold;">
            <?= htmlspecialchars($u->statut) ?>
          </span>
        </td>
        <td>
          <a href="<?= $update; ?>" style="color:#60a5fa; margin-right: 1rem;">modifier</a>
          <a href="<?= $delete; ?>" style="color:#ef4444;" onclick="return confirm('Voulez-vous vraiment supprimer cette commande ?');">supprimer</a>
        </td>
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

