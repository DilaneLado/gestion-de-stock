<?php
require_once '../service.php';

// Instancier le modèle


// Vérifier l'action
$action = $_GET['action'];

if ($action == 'create') {

    $fournisseurData = [
            'nom' => $_POST['nom'], 
            'prenom' => $_POST['prenom'],
            'email' => $_POST['email'],
            'adresse' => $_POST['adresse'],
            'telephone' => $_POST['telephone'],
           
           
            
        ];
        
        // Créer le fournisseur
        $fournisseurdb->create($fournisseurData);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'fournisseur ajouté avec succes.'
   );
   header('Location: ../app.php?vue=fournisseur');

}

if ($action == 'delete') {

    $idfournisseur=$_GET['key'];
        
        // Créer le fournisseur
        $fournisseurdb->delete($idfournisseur);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'fournisseur supprimer avec succes.'
   );
     header('Location: ../app.php?vue=fournisseur');

}

if ($action == 'update') {

 $idfournisseur=$_POST['idfournisseur'];
    $fournisseurData = [
            'nom' => $_POST['nom'],
            'prenom' => $_POST['prenom'],
            'email' => $_POST['email'],
            'telephone' => $_POST['telephone'],
            'adresse' => $_POST['adresse'],
            
        ];
        
        // Créer le produit
        $fournisseurdb->update($idfournisseur,$fournisseurData);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'fournisseur Modifier avec succes.'
   );
   header('Location: ../app.php?vue=fournisseur');

}













?>