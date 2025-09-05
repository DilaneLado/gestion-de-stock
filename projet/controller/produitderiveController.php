<?php
require_once '../service.php';

// Instancier le modèle (ex: $produitdb = new ProduitModel();)

$action = $_GET['action'];

if ($action == 'create') {

    $produitData = [
        'nom' => $_POST['nom'],
        'ref' => $_POST['ref'],
        'prix_unitaire' => $_POST['prix_unitaire'],
        'quantite_initiale' => $_POST['quantite_initiale'],
        'quantite_finale' => $_POST['quantite_initiale'],
        'seuil_alerte' => $_POST['seuil_alerte'],
        'capacite' => $_POST['capacite'],
        'date' => date('Y-m-d'),
        'unite' => $_POST['unite']
    ];
    
    $derivedb->create($deriveData);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Produit derive ajouté avec succès.'
    );
    header('Location: ../app.php?vue=derive');
}

if ($action == 'delete') {
    $id_produit = $_GET['key'];

    $derivedb->delete($id_produit);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Produit supprimé avec succès.'
    );
    header('Location: ../app.php?vue=derive');
}

if ($action == 'update') {
    $id_produit = $_POST['id_produit'];
    
    $produitData = [
       'nom' => $_POST['nom'],
        'ref' => $_POST['ref'],
        'prix_unitaire' => $_POST['prix_unitaire'],
        'quantite_initiale' => $_POST['quantite_initiale'],
        'seuil_alerte' => $_POST['seuil_alerte'],
        'capacite' => $_POST['capacite'],
        'date' => date('Y-m-d'),
        'unite' => $_POST['unite']
    ];

    $produitdb->update($id_produit, $produitData);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Produit derive modifié avec succès.'
    );
    header('Location: ../app.php?vue=derive');
}
?>
