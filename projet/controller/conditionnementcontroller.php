<?php
require_once '../service.php';

// Instancier le modèle


// Vérifier l'action
$action = $_GET['action'];

if ($action == 'create') {

    $condiData = [
            'id_produit' => $_POST['id_produit'], 
            'nom_conditionnement' => $_POST['nom_conditionnement'],   
            'prix_unitaire' => $_POST['prix_unitaire'], 
            'capacite' => $_POST['capacite'],  
            'unite' => $_POST['unite'], 
        ];
        
        // Créer le condi
        $condidb->create($condiData);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'conditionnement ajouté avec succes.'
   );
   header('Location: ../app.php?vue=condi');

}

if ($action == 'delete') {

    $idcondi=$_GET['key'];
        
        // Créer le condi
        $condidb->delete($idcondi);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'conditionnement supprimer avec succes.'
   );
     header('Location: ../app.php?vue=condi');

}

if ($action == 'update') {

 $idcondi=$_POST['idcondi'];
    $condiData = [
          'id_produit' => $_POST['id_produit'], 
            'nom_conditionnement' => $_POST['nom_conditionnement'], 
            'quantite_par_unite' => $_POST['quantite_par_unite'],  
            'prix_unitaire' => $_POST['prix_unitaire'], 
            'capacite' => $_POST['capacite'],  
            'unite' => $_POST['unite'], 
           
            
        ];
        
        // Créer le produit
        $condidb->update($id,$condiData);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'conditionnement Modifier avec succes.'
   );
   header('Location: ../app.php?vue=condi');

}













?>