<?php
require_once '../service.php';


  $action = $_GET['action'];


if ($action === 'create') {

     $commande = $_POST['idcommande'] ?? [];
  for ($i = 0; $i < count($commande); $i++) {

    $livraisonfournisseur = [
        'idcommande' => $commande[$i],
        'idfournisseur' => $_POST['idfournisseur'], 
        'date_reception' => date('Y-m-d'),
        'statut' => $_POST['statut'] ?? 'en_attente',
        'type_livraison' => $_POST['type_livraison'],
        'quantite_livree' => $_POST['quantite_livree'],
        'type_appro' => $_POST['type_appro']
    ];

    $livraisonfournidb->create($livraisonfournisseur);
    }
    
 $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Livraison ajouté avec succès.'
    );
    header("Location: ../app.php?vue=livraison_fournisseur");
}
?>
