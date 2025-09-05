<?php  
$produits=$produitdb->readAll();
?>

<div class="container mx-auto p-4">
  <div class="flex justify-between items-center mb-4">
    <h2 class="text-xl font-bold">Liste des produits</h2>
    <a href="app.php?vue=create_produit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
      + Ajouter un produit
    </a>
  </div>

  <input type="text" id="searchInput" placeholder="Rechercher un produit..." class="w-full mb-4 p-2 border rounded shadow">

  <div class="overflow-x-auto">
    <table class="w-full table-auto border-collapse border border-gray-300" id="produitTable">
      <thead class="bg-gray-100">
        <tr>
          <th class="border px-4 py-2">Nom</th>
          <th class="border px-4 py-2">Prix unitaire</th>
          <th class="border px-4 py-2">Qté initiale</th>
          <th class="border px-4 py-2">Qté finale</th>
          <th class="border px-4 py-2">Seuil alerte</th>
          <th class="border px-4 py-2">Date</th>
          <th class="border px-4 py-2">Unité</th>
          <th class="border px-4 py-2">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($produits as $u):
               $update = 'app.php?vue=update_produit&key='.$u->id_produit;
                  $delete = 'controller/produitcontroller.php?action=delete&key='.$u->id_produit;
                  
            
            ?>
          <tr class="hover:bg-gray-50">
            <td class="border px-4 py-2"><?= $u->nom ?></td>
            <td class="border px-4 py-2"><?= $u->prix_unitaire?></td>
            <td class="border px-4 py-2"><?= $u->quantite_initiale?></td>
            <td class="border px-4 py-2"><?= $u->quantite_finale?></td>
            <td class="border px-4 py-2"><?= $u->seuil_alerte?></td>
            <td class="border px-4 py-2"><?= $u->date?></td>
            <td class="border px-4 py-2"><?= $u->unite ?></td>
            <td class="border px-4 py-2 space-x-2">

              <a href="<?= $update?>" class="text-blue-500 hover:underline">Modifier</a>
              <a href="<?= $delete?>" class="text-red-500 hover:underline" onclick="return confirm('Supprimer ce produit ?')">Supprimer</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  const searchInput = document.getElementById('searchInput');
  searchInput.addEventListener('keyup', function () {
    const filter = searchInput.value.toLowerCase();
    const rows = document.querySelectorAll('#produitTable tbody tr');

    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(filter) ? '' : 'none';
    });
  });
</script>
