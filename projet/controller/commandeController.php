<?php
require_once '../service.php';

// Instancier le modèle


// Vérifier l'action
$action = $_GET['action'];

if ($action == 'create') {

    $idgestionnaire = $_SESSION['profil']->idgestionnaire ?? null;
    $date_commande = $_POST['date'] ?? date('Y-m-d');
    $statut = $_POST['statut'] ?? 'en_attente';

    // Tableaux reçus du formulaire
    $produits = $_POST['id_produit'] ?? [];
    $qtes = $_POST['qte'] ?? [];
    $pus = $_POST['pu'] ?? [];

    // Boucle sur tous les produits du panier
    for ($i = 0; $i < count($produits); $i++) {
        // Construction des données de chaque ligne de commande
        $commandeData = [
            'idgestionnaire' => $idgestionnaire,
            'id_produit' => $produits[$i],
            'qte' => $qtes[$i],
            'pu' => $pus[$i],
            'statut' => $statut,
            'date' => $date_commande
        ];

        // Insertion dans la base via le modèle
        $commandedb->create($commandeData);
    }

    $_SESSION['error'] = [
        'type' => 'success',
        'message' => 'Commande ajoutée avec succès.'
    ];
    header('Location: ../app.php?vue=commande');
    exit;
}


if ($action == 'delete') {

    $idcommande=$_GET['key'];
        
        // Créer le commande
        $commandedb->delete($idcommande);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'commande supprimer avec succes.'
   );
     header('Location: ../app.php?vue=commande');

}

if ($action == 'update') {

 $idcommande=$_POST['idcommande'];

   $commandeData = [
    'idgestionnaire' => $_SESSION['profil']->idgestionnaire ?? '',
    'id_produit' => $_POST['idproduit'] ?? '',
    'qte' => $_POST['qte'],
    'pu' => $_POST['pu'] ?? '',
    'statut' => $_POST['statut'] ?? 'en_attente',
    'date' => $_POST['date'] ?? date('Y-m-d'),
    ];
        
        // Créer le produit
        $commandedb->update($idcommande,$commandeData);

   $_SESSION['error']= array(
      'type' => 'success',
      'message' => 'commande Modifier avec succes.'
   );
   header('Location: ../app.php?vue=commande');

}


?>







 