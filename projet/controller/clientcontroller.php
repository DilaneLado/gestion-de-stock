<?php
require_once '../service.php';  // suppose que $clientdb est instancié ici

$action = $_GET['action'] ?? null;


if ($action == 'update') {
    $idclient = $_POST['idclient'] ?? null;
    if (!$idclient) {
        // Gérer erreur id manquant
        $_SESSION['error'] = [
            'type' => 'danger',
            'message' => 'ID client manquant.'
        ];
        header('Location: ../app.php?vue=client');
        exit;
    }

    $clientData = [
        'nom' => $_POST['nom'] ?? '',
        'telephone' => $_POST['telephone'] ?? '',
        'email' => $_POST['email'] ?? '',
        'adresse' => $_POST['adresse'] ?? ''
    ];

    $updated = $clientdb->update($idclient, $clientData);

    $_SESSION['error'] = [
        'type' => $updated ? 'success' : 'warning',
        'message' => $updated ? 'Client modifié avec succès.' : 'Aucune modification effectuée.'
    ];

    header('Location: ../app.php?vue=client');
    exit;
}

if ($action == 'delete') {
    $idclient = $_GET['key'] ?? null;
    if ($idclient) {
        $clientdb->delete($idclient);
        $_SESSION['error'] = [
            'type' => 'success',
            'message' => 'Client supprimé avec succès.'
        ];
    } else {
        $_SESSION['error'] = [
            'type' => 'danger',
            'message' => 'ID client manquant.'
        ];
    }

    header('Location: ../app.php?vue=client');
    exit;
}

// Pour afficher la liste des clients permanents dans la vue client
if ($action == 'list_permanent') {
    $clients = $clientdb->getPermanents();
    // Ici, tu passes $clients à ta vue ou tu fais echo JSON etc.
}
?>
