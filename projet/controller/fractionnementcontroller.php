<?php
require_once '../service.php';

// Instancier le modèle


// Vérifier l'action
$action = $_GET['action'];

if ($action == 'create') {

    $fractData = [
            'id_produit_parent' => $_POST['id_produit'], 
            'idcondi' => $_POST['idcondi'],   
            'quantite_parent' => $_POST['quantite_parent'], 
            // 'quantite_fils' => $_POST['quantite_fils'],  
          
        ];
        var_dump($fractData);
        
        // Créer le condi
        $fractdb->create($fractData);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'conditionnement ajouté avec succes.'
   );
   header('Location: ../app.php?vue=fract');

}

if ($action == 'delete') {

    $id=$_GET['key'];
        
        // Créer le condi
        $fractdb->delete($id);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'conditionnement supprimer avec succes.'
   );
     header('Location: ../app.php?vue=fract');

}

if ($action == 'update') {

 $id=$_POST['id'];
    $fractData = [
         'id_produit' => $_POST['id_produit'], 
            'idcondi' => $_POST['idcondi'],   
            'quantite_parent' => $_POST['quantite_parent'], 
            'quantite_fils' => $_POST['quantite_fils'], 
           
            
        ];
        
        // Créer le produit
        $condidb->update($id,$fractData);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'conditionnement Modifier avec succes.'
   );
   header('Location: ../app.php?vue=fract');

}













?>