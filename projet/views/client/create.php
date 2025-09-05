  
  
<div class="auth-container shadow">
        <!-- Inscription -->
        <form id="registerForm" class="fade-in" method="post" action="controller/clientController.php?action=create">
            <div class="text-center mb-4">
                <i class="bi bi-person-plus" style="font-size:2.5rem;color:#274472"></i>
                <div class="auth-title">Ajout d'un Client</div>
            </div>
            <div id="registerAlert"></div>
            <div class="row">
                <!-- idgestionnaire : auto-incrémenté, non demandé -->
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="nom">Nom</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="nom" name="nom" placeholder="Nom" required>
                    </div>
                </div>
       
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="telephone">Téléphone</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                        <input type="text" class="form-control" id="telephone" name="telephone" placeholder="Téléphone" required>
                    </div>
                </div>
                
            
           
             
           
            <input type="submit" class="btn btn-primary w-100 mb-2" value="Ajouter">
        </form>
   
    </div>
