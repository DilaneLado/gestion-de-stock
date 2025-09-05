<?php 
$id=$_GET['key'];
$condi=$condidb->Read($id);
$produits=$produitdb->readAll();


?>

<style>
        body {
            background: linear-gradient(120deg, #e3eafc 60%, #f8fafc 100%);
            min-height: 100vh;
        }
        .form-container {
            max-width: 650px;
            margin: 6vh auto;
            background: #fff;
            border-radius: 1.2rem;
            box-shadow: 0 2px 16px rgba(39,68,114,0.13);
            padding: 2.5rem 2rem;
            animation: fadeIn 0.8s;
            border: 1.5px solid #b3c6e7;
            position: relative;
        }
        .form-title {
            color: #274472;
            font-weight: 700;
            margin-bottom: 1.5rem;
            letter-spacing: 1px;
            z-index: 2;
            position: relative;
        }
        .form-label {
            font-weight: 600;
            color: #274472;
            letter-spacing: 0.5px;
            margin-bottom: 0.3rem;
        }
        .form-control, .form-select {
            border-radius: 0.7rem;
            border: 1.5px solid #b3c6e7;
            background: #e3eafc;
            font-size: 1.05rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #274472;
            box-shadow: 0 0 0 0.2rem rgba(39,68,114,0.12);
            background: #f1f5fb;
        }
        .input-group-text {
            background: #b3c6e7;
            border: none;
            color: #274472;
            font-weight: 600;
        }
        .btn-primary {
            background-color: #274472;
            border: none;
            border-radius: 0.7rem;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #1e355d;
        }
        @media (max-width: 991px) {
            .form-container { padding: 1.2rem 0.5rem; }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px);}
            to { opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
<div class="form-container shadow">
    <form method="post" action="controller/conditionnementcontroller.php?action=update" style="position:relative;z-index:2;">
        <div class="text-center mb-4">
            <i class="bi bi-arrow-left-right" style="font-size:2.5rem;color:#274472"></i>
            <div class="form-title">Conditionnement</div>
        </div>
       
           <div class="col-md-6">
                <label class="form-label" for="prix"> ID</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-box"></i></span>
                    <input type="number" class="form-control" id="prix" value="<?=$condi->id?>" name="id" min="1" required>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="id_conditionnement_cible">Produit </label>
                 <select class="form-select" id="" name="id_produit" required>
                            <option value="">Sélectionner un produit</option>
                            <?php foreach ($produits as $p): ?>
                                <option value="<?= $p->id_produit ?>"
                               <?php  if ($condi->id_produit==$p->id_produit):?> 
									selected 
								<?php endif; ?> >
                                    <?= $p->nom ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="prix"> Nom  conditionnement</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-box"></i></span>
                    <input type="text" class="form-control" id="prix" value="<?=$condi->nom_conditionnement?>" name="nom_conditionnement" required>
                </div>
            </div>

               <div class="col-md-6">
                <label class="form-label" for="prix"> Quantite par Unite</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-box"></i></span>
                    <input type="number" class="form-control" id="prix" value="<?=$condi->quantite_par_unite?>" name="quantite_par_unite" required>
                </div>
            </div>

               <div class="col-md-6">
                <label class="form-label" for="prix"> Prix Unitaire</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-box"></i></span>
                    <input type="number" class="form-control"  value="<?=$condi->prix_unitaire?>" name="prix_unitaire" required>
                </div>
            </div>
         
        
        <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="reset" class="btn btn-outline-danger">
                <i class="bi bi-x-lg"></i> Annuler
            </button>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i> Valider le fractionnement
            </button>
        </div>
    </form>
</div>
</body>
</html>