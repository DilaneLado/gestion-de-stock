<?php
require_once '../service.php';

// Instancier le modèle


// Vérifier l'action
$action = $_GET['action'];

if ($action == 'create') {

    $clientData = [
            'nom' => $_POST['nom'], 
            'telephone' => $_POST['telephone'],   
        ];
        
        // Créer le client
        $clientdb->create($clientData);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'client ajouté avec succes.'
   );
   header('Location: ../app.php?vue=client');

}

if ($action == 'delete') {

    $idclient=$_GET['key'];
        
        // Créer le client
        $clientdb->delete($idclient);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'client supprimer avec succes.'
   );
     header('Location: ../app.php?vue=client');

}

if ($action == 'update') {

 $idclient=$_POST['idclient'];
    $clientData = [
            'nom' => $_POST['nom'],
            'telephone' => $_POST['telephone'],
           
            
        ];
        
        // Créer le produit
        $clientdb->update($idclient,$clientData);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'client Modifier avec succes.'
   );
   header('Location: ../app.php?vue=client');

}













?>