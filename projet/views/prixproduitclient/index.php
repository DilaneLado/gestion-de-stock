<?php
$prixclient=$prixclientdb->ReadAll();

?>
  <div class="dashboard-section">
    <h5 class="section-title">Derniers Prix Par Client</h5>
    <table class="table table-dark table-hover table-bordered">
      <thead>
        <tr>
          
           <th>Produit</th>
           <th>Types Client</th>
           <th>Prix</th>
           <th>Options</th>
        
        </tr>
      </thead>
      

      <tbody>

        <?php foreach ($prixclient as $u): 
                  
                  $update = 'app.php?vue=update_prixclient&key='.$u->idprix;
                  $delete = 'controller/prixclientController.php?action=delete&key='.$u->idprix;
                  
                  
                  ?>
                <tr>
                    <td><?= $u->nom ?></td>
                    <td><?= $u->type_client ?></td>
                    <td><?= $u->prix ?></td>
                  
                    <td >
                        <a href="<?= $update;?>">update</a>
                        <a href="<?= $delete;?>">delete</a>
                  </td>
                   
                </tr>
                <?php endforeach; ?>
      </tbody>
    </table>
  </div>