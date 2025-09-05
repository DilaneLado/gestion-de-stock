<?php
$condi = $condidb->ReadAll();
?>

<div class="dashboard-section" style="width: 95%; max-width: 1400px; padding: 0 20px; margin: 2rem auto; color: #bfdbfe; font-family: Arial, sans-serif;">

  <!-- HEADER VISUEL avec forme décorative -->
 
    <h1 style="margin: 0; font-size: 2.8rem; font-weight: 700; text-align: center; text-shadow: 0 2px 6px rgba(0,0,0,0.3);">
      Gestion des Conditionnements
    </h1>
    <p style="text-align: center; margin-top: 0.6rem; font-size: 1.2rem; color: #93c5fd; text-shadow: 0 1px 3px rgba(0,0,0,0.2);">
      Retrouvez ici la liste des conditionnements disponibles. Utilisez la barre de recherche pour filtrer rapidement.
    </p>



  <!-- Lien bouton vers page d'ajout complète -->
  <div style="text-align:center; margin-bottom: 1.5rem;">
    <a href="app.php?vue=create_condi" style="color: #60a5fa; font-weight: 600; text-decoration: underline; cursor: pointer; font-size: 1.1rem;">
      Aller à la page complète d'ajout &rarr;
    </a>
  </div>

  <!-- Barre de recherche -->
  <input
    type="text"
    id="searchTable"
    placeholder="Rechercher un conditionnement ou produit..."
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
        <th>Produit</th>
        <th>Nom Conditionnement</th>
        <th>Unité</th>
        <th>Capacité</th>
        <th>Prix unitaire</th>
        <th>Options</th>
      </tr>
    </thead>
    <tbody id="tableBody">
      <?php foreach ($condi as $u):
        $update = 'app.php?vue=update_condi&key=' . $u->idcondi;
        $delete = 'controller/conditionnementcontroller.php?action=delete&key=' . $u->idcondi;
      ?>
      <tr style="color:#e0e7ff;">
        <td><?= htmlspecialchars($u->nom) ?></td>
        <td><?= htmlspecialchars($u->nom_conditionnement) ?></td>
        <td><?= htmlspecialchars($u->unite) ?></td>
        <td><?= htmlspecialchars($u->capacite) ?></td>
        <td><?= number_format($u->prix_unitaire, 2, ',', ' ') ?> FCFA</td>
        <td>
          <a href="<?= $update; ?>" style="color:#60a5fa; margin-right: 1rem;">modifier</a>
          <a href="<?= $delete; ?>" style="color:#ef4444;" onclick="return confirm('Voulez-vous vraiment supprimer ce conditionnement ?');">supprimer</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p style="color:#93c5fd; font-size: 0.9rem; margin-top: 1rem; text-align:center;">
    Vous pouvez rechercher par nom de produit, nom de conditionnement, unité, capacité ou prix unitaire.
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
