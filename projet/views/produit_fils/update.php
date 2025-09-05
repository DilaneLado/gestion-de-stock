<?php
$id_produit = $_GET['key'];

$produit= $derivedb->read($id_produit);

?>

<style>

   .form-container {
      max-width: 600px;
      margin: auto;
      background: rgba(255 255 255 / 0.05);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.7);
      border: 1px solid rgba(255 255 255 / 0.1);
      backdrop-filter: blur(15px);
    }
    h3 {
      color: #fff;
      margin-bottom: 30px;
      text-align: center;
      border-bottom: 1px solid rgba(255 255 255 / 0.15);
      padding-bottom: 8px;
    }
    label.form-label {
      color: #ccc;
      font-weight: 500;
    }
    .form-control, .form-select {
      background: rgba(255 255 255 / 0.1);
      border: 1px solid rgba(255 255 255 / 0.25);
      color: #eee;
      transition: background-color 0.3s ease, border-color 0.3s ease;
    }
    .form-control:focus, .form-select:focus {
      background: rgba(255 255 255 / 0.15);
      border-color: #4a90e2;
      color: black;
      box-shadow: 0 0 8px #4a90e2aa;
      outline: none;
    }
    ::placeholder {
      color: #bbb;
      opacity: 1;
    }
    .btn-primary {
      background-color: #4a90e2;
      border: none;
      box-shadow: 0 4px 12px rgba(74, 144, 226, 0.5);
      transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
      background-color: #357abd;
      box-shadow: 0 6px 16px rgba(53, 122, 189, 0.8);
    }
  </style>
</head>
<body>

<div class="container">
  <div class="form-container">
    <h3 class="mb-4 text-center">Ajouter un produit</h3>
    <form action="controller\produitderiveController.php?action=update" method="POST">

      <div class="mb-3">
        <label class="form-label">ID</label>
        <input type="text" name="id_produit" value="<?= $produit->id_produit?>" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Nom du produit</label>
        <input type="text" name="nom" value="<?= $produit->nom?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Prix unitaire</label>
        <input type="number" name="prix_unitaire" value="<?= $produit->prix_unitaire?>" class="form-control" step="0.01" min="0" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Quantité initiale</label>
        <input type="number" name="quantite_initiale" value="<?= $produit->quantite_finale?>"  class="form-control" step="1" min="0" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Quantité finale</label>
        <input type="number" name="quantite_finale" value="<?= $produit->quantite_finale?>" class="form-control" step="1" min="0" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Seuil d'alerte</label>
        <input type="number" name="seuil_alerte" value="<?= $produit->seuil_alerte?>" class="form-control" step="1" min="0" required>
      </div>


      <div class="mb-4">
        <label class="form-label">Unité</label>
        <select name="unite"  class="form-select" required>
          <option value="">-- Choisir une unité --</option>
          <option value="pièce"  <?php if($produit->unite=="piece"){?>selected <?php }?>>Pièce</option>
          <option value="kg" <?php if($produit->unite=="kg"){?>selected <?php }?>>Kilogramme (kg)</option>
          <option value="g" <?php if($produit->unite=="g"){?>selected <?php }?>>Gramme (g)</option>
          <option value="litre" <?php if($produit->unite=="litre"){?>selected <?php }?>>Litre (L)</option>
          <option value="ml" <?php if($produit->unite=="ml"){?>selected <?php }?>>Millilitre (mL)</option>
          <option value="mètre" <?php if($produit->unite=="mètre"){?>selected <?php }?>>Mètre (m)</option>
          <option value="paquet" <?php if($produit->unite=="paquet"){?>selected <?php }?>>Paquet</option>
          <option value="boîte" <?php if($produit->unite=="boite"){?>selected <?php }?>>Boîte</option>
          <option value="sachet" <?php if($produit->unite=="sachet"){?>selected <?php }?>>Sachet</option>
        </select>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Modifer le produit</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
