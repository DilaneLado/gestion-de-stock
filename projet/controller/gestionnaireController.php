<?php
require_once '../service.php';

// Instancier le modèle


// Vérifier l'action
$action = $_GET['action'];

if ($action == 'create') {

    $userData = [
            'nom' => $_POST['nom'], 
            'prenom' => $_POST['prenom'],
            'email' => $_POST['email'],
            'adresse' => $_POST['adresse'],
             'telephone' => $_POST['telephone'],
            'password' => $_POST['password'],
            'role' => $_POST['role'],
            
        ];
        
        // Créer le user
        $userdb->create($userData);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'user ajouté avec succes.'
   );
   header('Location: ../app.php?vue=utilisateur');

}

if ($action == 'delete') {

    $idgestionnaire=$_GET['key'];
        
        // Créer le user
        $userdb->delete($idgestionnaire);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'user supprimer avec succes.'
   );
     header('Location: ../app.php?vue=utilisateur');

}

if ($action == 'update') {

 $idgestionnaire=$_POST['idgestionnaire'];
    $userData = [
            'nom' => $_POST['nom'],
            'prenom' => $_POST['prenom'],
            'email' => $_POST['email'],
            'password' => $_POST['password'],
            'telephone' => $_POST['telephone'],
            'role' => $_POST['role'],
            'adresse' => $_POST['adresse'],
            
        ];
        
        // Créer le produit
        $userdb->update($idgestionnaire,$userData);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'utilisateur Modifier avec succes.'
   );
   header('Location: ../app.php?vue=utilisateur');

}













?>