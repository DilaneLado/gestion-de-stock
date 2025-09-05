<?php
require_once '../service.php';

// Instancier le modèle (ex: $produitdb = new ProduitModel();)

$action = $_GET['action'];

if ($action == 'create') {

       $commande = $_POST['idcommande'] ?? [];

    for ($i = 0; $i < count($commande); $i++) {
      $paimentData = [
        'idcommande' => $commande[$i],
        'montant_total' => $_POST['montant_total'],
        'type_paiement' => $_POST['type_paiement'],
        'idfournisseur' => $_POST['idfournisseur'],
         'montant' => $_POST['montant'],
        'reste_paye' => $_POST['reste_paye'],
        'date' => date('Y-m-d'),
       
    ];

     $paimentdb->create($paimentData);
    }
    
   

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'paiment ajouté avec succès.'
    );
    header('Location: ../app.php?vue=paiement_fournisseur');
}

if ($action == 'delete') {
    $idpaiement_fournisseur = $_GET['key'];

    $paimentdb->delete($idpaiement_fournisseur);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'paiement supprimé avec succès.'
    );
    header('Location: ../app.php?vue=paiement_fournisseur');
}

if ($action == 'update') {
    $idpaiement_fournisseur = $_POST['idpaiement_fournisseur'];
    
    $paiementData = [
        'idcommande' => $_POST['idcommande'],
        'montant_total' => $_POST['montant_total'],
        'idfournisseur' => $_POST['idfournisseur'],
        'type_paiement' => $_POST['type_paiement'],
         'montant' => $_POST['montant'],
        'reste_paye' => $_POST['reste_paye'],
        'date' => date('Y-m-d'),
    ];

    $paimentdb->update($idpaiement_fournisseur, $paiementData);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'paiment modifié avec succès.'
    );
    header('Location: ../app.php?vue=paiement_fournisseur');
}
?>
