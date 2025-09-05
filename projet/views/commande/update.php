<?php 
$commande=$_GET['key'];

$commande=$commandedb->Read($commande);
$produits=$produitdb->readAll();
$fournisseurs = $fournisseurdb->readAll();
?>


<div class="form-container shadow" style="max-width:900px; margin: auto;">
  <form method="post" action="controller/conditionnementcontroller.php?action=create" style="position:relative;z-index:2;">
    <div class="text-center mb-3">
      <i class="bi bi-box-seam" style="font-size:3rem; color:#60a5fa;"></i>
      <div class="form-title">Ajouter une commande</div>
      <!-- <div class="form-subtitle">
        Choisissez un produit, définissez son conditionnement et son prix unitaire. Ce formulaire vous permet de gérer efficacement vos stocks en fractionnant les produits.
      </div> -->
    </div>


   <div class="d-flex justify-content-end m-5">
  <a href="app.php?vue=condi" class="">Voir liste produit</a>
</div>
       <div class="row g-3 mb-3 align-items-end">
      <div class="col-md-8">
        <label class="form-label" for="nom_conditionnement">id</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-box"></i></span>
          <input type="text" class="form-control" id="idcondi" name="idcondi"value="<?=$condi->idcondi?>" placeholder="Ex : Carton, Paquet..." required>
        </div>
      </div>

       <div class="mb-4">
      <label class="form-label" for="idfournisseur">Fournisseur</label>
      <select class="form-select" name="idfournisseur" id="idfournisseur" required>
        <?php foreach ($fournisseurs as $f): ?>
          <option value="<?= htmlspecialchars($f->idfournisseur) ?>"
      
                               <?php  if ($commande->idfournisseur==$f->idfournisseur):?> 
									selected 
								<?php endif; ?> >
            <?= htmlspecialchars($f->nom) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <!-- Recherche produit -->
    <label for="searchInput" class="form-label">Rechercher un produit</label>
    <input type="text" id="searchInput" placeholder="Tapez pour filtrer la liste..." autocomplete="off" class="form-control mb-2">

    <div class="mb-4">
      <label class="form-label" for="id_produit">Produit</label>
      <select class="form-select" id="" name="id_produit" required>
                            <option value="">Sélectionner un produit</option>
                            <?php foreach ($produits as $p): ?>
                                <option value="<?= $p->id_produit ?>"
                               <?php  if ($commande->id_produit==$p->id_produit):?> 
									selected 
								<?php endif; ?> >
                                    <?= $p->nom ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
    </div>

 
    <div class="row g-3 mb-3 align-items-end">
      <div class="col-md-8">
        <label class="form-label" for="nom_conditionnement">Nom conditionnement</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-box"></i></span>
          <input type="text" class="form-control" id="nom_conditionnement" value="<?=$condi->nom_conditionnement?>" name="nom_conditionnement" placeholder="Ex : Carton, Paquet..." required>
        </div>
      </div>

      <div class="col-md-4">
        <label class="form-label" for="unite">Unité</label>
        <select name="unite" id="unite" class="form-select" required>
          <option class="text-dark">-- Choisir une unité --</option>
          <option  class="text-dark"    <?php if($condi->unite == 'pièce'){?>selected <?php }?> value="pièce">Pièce</option>
          <option  class="text-dark"   <?php if($condi->unite == 'kg'){?>selected <?php }?> value="kg">Kilogramme (kg)</option>
          <option class="text-dark"     <?php if($condi->unite == 'g'){?>selected <?php }?> value="g">Gramme (g)</option>
          <option class="text-dark"    <?php if($condi->unite == 'litre'){?>selected <?php }?> value="litre">Litre (L)</option>
          <option class="text-dark"   <?php if($condi->unite == 'ml'){?>selected <?php }?> value="ml">Millilitre (mL)</option>
          <option class="text-dark"     <?php if($condi->unite == 'mètre'){?>selected <?php }?> value="mètre">Mètre (m)</option>
          <option class="text-dark"    <?php if($condi->unite == 'paquet'){?>selected <?php }?> value="paquet">Paquet</option>
          <option class="text-dark"    <?php if($condi->unite == 'boite'){?>selected <?php }?> value="boîte">Boîte</option>
          <option class="text-dark"    <?php if($condi->unite == 'sachet'){?>selected <?php }?> value="sachet">Sachet</option>
        </select>
      </div>
    </div>

    <div class="row g-3 mb-3 align-items-end">
      <div class="col-md-6">
        <label class="form-label" for="capacite">Capacité</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-grid-3x3-gap"></i></span>
          <input type="number" class="form-control" id="capacite" value="<?=$condi->capacite?>" name="capacite" min="1" placeholder="Ex : 10" required>
        </div>
      </div>

      <div class="col-md-6">
        <label class="form-label" for="prix_unitaire">Prix unitaire</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
          <input type="number" class="form-control" id="prix_unitaire" value="<?=$condi->prix_unitaire?>" name="prix_unitaire" min="0" step="0.01" placeholder="Ex : 1500.00" required>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
      <button type="reset" class="btn btn-outline-danger">
        <i class="bi bi-x-lg"></i> Annuler
      </button>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i> Modifer le conditionnement
      </button>
    </div>
  </form>
</div>

<script>
  const searchInput = document.getElementById('searchInput');
  const select = document.getElementById('id_produit');
  
  // Sauvegarde des options originales (hors option vide)
  const allOptions = Array.from(select.options).filter(opt => opt.value !== "");

  searchInput.addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    
    // Vider le select sauf option vide (remettre la première option)
    select.innerHTML = '';
    const emptyOption = document.createElement('option');
    emptyOption.value = '';
    emptyOption.textContent = 'Sélectionner un produit';
    select.appendChild(emptyOption);

    // Ajouter uniquement les options correspondant au filtre
    allOptions.forEach(option => {
      if (option.text.toLowerCase().includes(filter)) {
        select.appendChild(option);
      }
    });

    // Remettre à zéro la sélection
    select.value = '';
  });
</script>






