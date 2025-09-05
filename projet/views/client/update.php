<?php 
$idfournisseur=$_GET['key'];

$fournisseur=$fournisseurdb->Read($idfournisseur);
?>

<div class="form-container shadow" style="max-width:900px; margin: auto;">
  <form method="post" action="controller/fournisseurcontroller.php?action=update" style="position:relative;z-index:2;">
    <div class="text-center mb-3">
      <i class="bi bi-box-seam" style="font-size:3rem; color:#60a5fa;"></i>
      <div class="form-title">Ajouter un Fournisseur</div>
      <!-- <div class="form-subtitle">
        Choisissez un produit, définissez son conditionnement et son prix unitaire. Ce formulaire vous permet de gérer efficacement vos stocks en fractionnant les produits.
      </div> -->
    </div>


   <div class="d-flex justify-content-end m-5">
  <a href="app.php?vue=founisseur" class="">Voir liste Fournisseur</a>
</div>


 <div class="row g-3 mb-3 align-items-end">
      <div class="col-md-8">
        <label class="form-label" for="nom">ID</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-box"></i></span>
          <input type="text" class="form-control" id="idfournisseur" name="idfournisseur" value="<?=$fournisseur->idfournisseur?>" required>
        </div>
      </div>
  
    <div class="row g-3 mb-3 align-items-end">
      <div class="col-md-8">
        <label class="form-label" for="nom"></label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-box"></i></span>
          <input type="text" class="form-control" id="nom"value="<?=$fournisseur->nom?>" name="nom" placeholder="Ex : talla, fend..." required>
        </div>
      </div>

   <div class="row g-3 mb-3 align-items-end">
      <div class="col-md-6">
        <label class="form-label" for="capacite">Prenom</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-grid-3x3-gap"></i></span>
          <input type="text" class="form-control" id="prenom"value="<?=$fournisseur->prenom?>" name="prenom" min="1" placeholder="Ex : leo" required>
        </div>
      </div>
        <div class="row g-3 mb-3 align-items-end">
      <div class="col-md-6">
        <label class="form-label" for="capacite">email</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-grid-3x3-gap"></i></span>
          <input type="text" class="form-control" id="email" name="email" value="<?=$fournisseur->email?>" placeholder="Ex : leo@gmail" required>
        </div>
      </div>

    <div class="row g-3 mb-3 align-items-end">
      <div class="col-md-6">
        <label class="form-label" for="capacite">telephone</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-grid-3x3-gap"></i></span>
          <input type="number" class="form-control" id="telephone" name="telephone" value="<?=$fournisseur->telephone?>" placeholder="Ex : 656703.." required>
        </div>
      </div>

      <div class="col-md-6">
        <label class="form-label" for="prix_unitaire">Adresse</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
          <input type="text" class="form-control" id="adresse" name="adresse" value="<?=$fournisseur->adresse?>" required>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
      <button type="reset" class="btn btn-outline-danger">
        <i class="bi bi-x-lg"></i> Annuler
      </button>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i> Modifer le fournisseur
      </button>
    </div>
  </form>
</div>












