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
<?php

$ref = "R" . rand(0, 3000);
?>
<div class="container">
  <div class="form-container">
    <h3>Ajouter un produit</h3>
    <form action="controller/produitcontroller.php?action=create" method="POST">
      <div class="mb-3">
  <label class="form-label" for="ref">Référence du produit</label>
  <input type="text" id="ref" name="ref" class="form-control" required placeholder="Ex: R1234" value="<?= htmlspecialchars($ref) ?>" />
</div>
      <div class="mb-3">
        <label class="form-label" for="nom">Nom du produit</label>
        <input type="text" id="nom" name="nom" class="form-control" required placeholder="Ex: Stylo" />
      </div>

      <div class="mb-3">
        <label class="form-label" for="prix_unitaire">Prix unitaire</label>
        <input type="number" id="prix_unitaire" name="prix_unitaire" class="form-control" step="0.01" min="0" required placeholder="Ex: 2.50" />
      </div>

      <div class="mb-3">
        <label class="form-label" for="quantite_initiale">Quantité initiale</label>
        <input type="number" id="quantite_initiale" name="quantite_initiale" class="form-control" step="1" min="0" required placeholder="Ex: 100" />
      </div>

      <div class="mb-3">
        <label class="form-label" for="seuil_alerte">Seuil d'alerte</label>
        <input type="number" id="seuil_alerte" name="seuil_alerte" class="form-control" step="1" min="0" required placeholder="Ex: 10" />
      </div>

       <div class="mb-3">
        <label class="form-label" for="seuil_alerte">Capacite</label>
        <input type="number" id="" name="capacite" class="form-control" step="1" min="0" required placeholder="Ex: 10" />
      </div>

      <div class="mb-4">
        <label class="form-label" for="unite">Unité</label>
        <select name="unite" id="unite" class="form-select" required>
          <option value="">-- Choisir une unité --</option>
          <option value="pièce">Pièce</option>
          <option value="kg">Kilogramme (kg)</option>
          <option value="g">Gramme (g)</option>
          <option value="litre">Litre (L)</option>
          <option value="ml">Millilitre (mL)</option>
          <option value="mètre">Mètre (m)</option>
          <option value="paquet">Paquet</option>
          <option value="boîte">Boîte</option>
          <option value="sachet">Sachet</option>
        </select>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Ajouter le produit</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
