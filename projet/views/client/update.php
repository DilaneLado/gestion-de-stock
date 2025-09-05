 <?php 
 $idfournisseur = $_GET['key'];
 $fournisseur = $fournisseurdb->read($idfournisseur);
 
 
 ?>
 
 <div class="auth-container shadow">
        <!-- Inscription -->
        <form id="registerForm" class="fade-in" method="post" action="controller/fournisseurController.php?action=update">
            <div class="text-center mb-4">
                <i class="bi bi-person-plus" style="font-size:2.5rem;color:#274472"></i>
                <div class="auth-title">Modifier d'un Fournisseur</div>
            </div>
            <div id="registerAlert"></div>
            <div class="row">
              

            <div class="col-md-6 mb-3">
                    <label class="form-label" for="idfournisseur">idfournisseur</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="idfournisseur" name="idfournisseur" value="<?= $fournisseur->idfournisseur?>" placeholder="idfournisseur" required>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label" for="nom">Nom</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="nom" value="<?= $fournisseur->nom?>" name="nom" placeholder="Nom" required>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="prenom">Prénom</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="prenom" value="<?= $fournisseur->prenom?>" name="prenom" placeholder="Prénom" required>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" value="<?= $fournisseur->email?>" name="email" placeholder="Votre email" required>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="telephone">Téléphone</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                        <input type="text" class="form-control" id="telephone" name="telephone" value="<?= $fournisseur->telephone?>" placeholder="Téléphone" required>
                    </div>
                </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label" for="adresse">Adresse</label> 
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-adresse"></i></span>
                        <input type="text" class="form-control" id="adresse" value="<?= $fournisseur->adresse ?>" name="adresse" placeholder="adresse" required>
                    </div>
                </div>
    
             
             
           
            <input type="submit" class="btn btn-primary w-100 mb-2" value="Modifier">
        </form>
   
    </div>
