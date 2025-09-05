<?php  
$produits=$derivedb->readAll();
?>

<div class="dashboard-section" style="width: 95%; max-width: 1400px; padding: 0 20px; margin: 2rem auto; color: #bfdbfe; font-family: Arial, sans-serif;">

  <!-- HEADER VISUEL avec forme décorative -->
 
    <h1 style="margin: 0; font-size: 2.8rem; font-weight: 700; text-align: center; text-shadow: 0 2px 6px rgba(0,0,0,0.3);">
      Gestion des Produits Derive
    </h1>
    <p style="text-align: center; margin-top: 0.6rem; font-size: 1.2rem; color: #93c5fd; text-shadow: 0 1px 3px rgba(0,0,0,0.2);">
      Retrouvez ici la liste des Produits disponibles. Utilisez la barre de recherche pour filtrer rapidement.
    </p>



  <!-- Lien bouton vers page d'ajout complète -->
  <!-- <div style="text-align:center; margin-bottom: 1.5rem;">
    <a href="app.php?vue=create_produit" style="color: #60a5fa; font-weight: 600; text-decoration: underline; cursor: pointer; font-size: 1.1rem;">
      Aller à la page complète d'ajout &rarr;
    </a>
  </div> -->

  <!-- Barre de recherche -->
  <input
    type="text"
    id="searchTable"
    placeholder="Rechercher un produit ..."
    style="
      width: 100%;
      padding: 0.75rem 1rem;
      margin-bottom: 1.5rem;
      border-radius: 0.6rem;
      border: 2px solid #3b82f6;
      background: rgba(255,255,255,0.12);
      color: #e0e7ff;
      font-size: 1.1rem;
      outline: none;
      transition: border-color 0.3s, box-shadow 0.3s;
      box-shadow: 0 0 5px rgba(59,130,246,0.5);
    "
    onfocus="this.style.borderColor='#60a5fa'; this.style.boxShadow='0 0 8px #60a5fa';"
    onblur="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 5px rgba(59,130,246,0.5)';"
  />

  <!-- Tableau conditionnements -->
  <table class="table table-dark table-hover table-bordered" style="backdrop-filter: blur(8px); background: rgba(30,41,59,0.7); border-color: #60a5fa; width: 100%; border-radius: 8px; overflow: hidden;">
    <thead>
      <tr style="color:#bfdbfe;">
        <th class="border px-4 py-2">Nom</th>
          <th class="border px-4 py-2">Prix unitaire</th>
          <th class="border px-4 py-2">Qté initiale</th>
          <th class="border px-4 py-2">Qté finale</th>
          <th class="border px-4 py-2">Seuil alerte</th>
          <th class="border px-4 py-2">Date</th>
          <th class="border px-4 py-2">Unité</th>
          <th class="border px-4 py-2">Actions</th>
        </tr>
      </tr>
    </thead>
    <tbody id="tableBody">
      <?php foreach ($produits as $u):
               $update = 'app.php?vue=update_derive&key='.$u->id_produit;
                  $delete = 'controller/produitderiveController.php?action=delete&key='.$u->id_produit;
      ?>
      <tr style="color:#e0e7ff;">
         <td class="border px-4 py-2"><?= $u->nom ?></td>
            <td class="border px-4 py-2"><?= $u->prix_unitaire?>Fcfa</td>
            <td class="border px-4 py-2"><?= $u->quantite_initiale?></td>
            <td class="border px-4 py-2"><?= $u->quantite_finale?></td>
            <td class="border px-4 py-2"><?= $u->seuil_alerte?></td>
            <td class="border px-4 py-2"><?= $u->date?></td>
            <td class="border px-4 py-2"><?= $u->unite ?></td>
            <td>
          <!-- <a href="<?= $update; ?>" style="color:#60a5fa; margin-right: 1rem;">modifier</a> -->
          <a href="<?= $delete; ?>" style="color:#ef4444;" onclick="return confirm('Voulez-vous vraiment supprimer ce conditionnement ?');">supprimer</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p style="color:#93c5fd; font-size: 0.9rem; margin-top: 1rem; text-align:center;">
    Vous pouvez rechercher par nom de produit,  unité, capacité ou prix unitaire.
  </p>
</div>

<script>
  // Recherche dynamique dans le tableau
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
