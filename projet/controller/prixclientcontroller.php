<?php
require_once '../service.php';

// Instancier le modèle


// Vérifier l'action
$action = $_GET['action'];

if ($action == 'create') {

    $prixclientData = [
            'id_produit' => $_POST['id_produit'], 
            'type_client' => $_POST['type_client'], 
            'prix' => $_POST['prix'],  
        ];
        
        // Créer le prixclient
        $prixclientdb->create($prixclientData);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'prixclient ajouté avec succes.'
   );
   header('Location: ../app.php?vue=prixclient');

}

if ($action == 'delete') {

    $idprix=$_GET['key'];
        
        // Créer le prixclient
        $prixclientdb->delete($idprix);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'prixclient supprimer avec succes.'
   );
     header('Location: ../app.php?vue=prixclient');

}

if ($action == 'update') {

 $idprix=$_POST['idprix'];
    $prixclientData = [
            'id_produit' => $_POST['id_produit'],
            'type_client' => $_POST['type_client'],
            'prix' => $_POST['prix'],
           
            
        ];
        
        // Créer le produit
        $prixclientdb->update($idprix,$prixclientData);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'prixclient Modifier avec succes.'
   );
   header('Location: ../app.php?vue=prixclient');

}













?>