<?php
$fournisseur=$fournisseurdb->readAll();

?>
  <div class="dashboard-section">
    <h5 class="section-title">Derniers fournisseurs</h5>
    <table class="table table-dark table-hover table-bordered">
      <thead>
        <tr>
          
           <th>Nom</th>
           <th>Prenom</th>
           <th>Email</th>
           <th>Telephone</th>
           <th>Adresse</th>
           <th>Options</th>
        
        </tr>
      </thead>
      

      <tbody>

        <?php foreach ($fournisseur as $u): 
                  
                  $update = 'app.php?vue=update_fournisseur&key='.$u->idfournisseur;
                  $delete = 'controller/fournisseurController.php?action=delete&key='.$u->idfournisseur;
                  
                  
                  ?>
                <tr>
                    <td><?= $u->nom ?></td>
                    <td><?= $u->prenom ?></td>
                    <td><?= $u->email ?></td>
                    <td><?= $u->telephone ?></td>
                    <td><?= $u->adresse ?></td>
                  
                    <td >
                        <a href="<?= $update;?>">update</a>
                        <a href="<?= $delete;?>">delete</a>
                  </td>
                   
                </tr>
                <?php endforeach; ?>
      </tbody>
    </table>
  </div>