<?php
require_once '../service.php';
require_once '../fpdf/fpdf.php'; 

$action = $_GET['action'] ?? '';

if ($action == 'create') {
    $idgestionnaire = $_SESSION['profil']->idgestionnaire ?? null;

    $id_produit = $_POST['id_produit'] ?? [];
    $quantite = $_POST['quantite'] ?? [];

    $clientData = [
        'nom'       => $_POST['nom_client'] ?? '',
        'email'     => $_POST['email_client'] ?? '',
        'adresse'   => $_POST['adresse_client'] ?? '',
        'telephone' => $_POST['telephone_client'] ?? '',
         'statut' =>  'Occasionnel ',
    ];

    $achatData = [
        'date'           => $_POST['date_achat'] ?? date('Y-m-d'),
        'statut'         => 'en attente',
        'type_paiement'  => $_POST['type_paiement'] ?? 'total',
        'idgestionnaire' => $idgestionnaire
    ];

    // Regrouper les produits
    $produits = [];
    for ($i = 0; $i < count($id_produit); $i++) {
        $produits[] = [
            'id_produit' => (int)$id_produit[$i],
            'quantite'   => (int)$quantite[$i]
        ];
    }

    $achatdb->createWithClientAndProducts($clientData, $achatData, $produits);

    $_SESSION['error'] = [
        'type'    => 'success',
        'message' => 'Achat ajouté avec succès.'
    ];
    header('Location: ../app.php?vue=achat');
    exit;
}


if ($action=='createpermanent') {


      $idgestionnaire = $_SESSION['profil']->idgestionnaire ?? null;

    $id_produit = $_POST['id_produit'] ?? [];
    $quantite = $_POST['quantite'] ?? [];

    $clientData = [];

    $achatData = [
        'date'           => $_POST['date_achat'] ?? date('Y-m-d'),
        'statut'         => 'en attente',
        'type_paiement'  => $_POST['type_paiement'] ?? 'total',
        'idgestionnaire' => $idgestionnaire
    ];

    // Regrouper les produits
    $produits = [];
    for ($i = 0; $i < count($id_produit); $i++) {
        $produits[] = [
            'id_produit' => (int)$id_produit[$i],
            'quantite'   => (int)$quantite[$i]
        ];
    }

    $achatdb->createWithClientAndProducts($clientData, $achatData, $produits);

    $_SESSION['error'] = [
        'type'    => 'success',
        'message' => 'Achat ajouté avec succès.'
    ];
    header('Location: ../app.php?vue=achat');
    exit;

}


if ($action=='delete') {

    $idachat=$_POST['key'];
 
    $achatdb->delete($idachat);


     $_SESSION['error'] = [
        'type' => 'success',
        'message' => 'Achat supprimer avec succès.'
    ];
    header('Location: ../app.php?vue=achat');
    exit;

}


if ($action == 'facture') {

    function truncateText($text, $maxLength = 40) {
        return (mb_strlen($text) > $maxLength) ? mb_substr($text, 0, $maxLength - 3).'...' : $text;
    }

    $idclient = isset($_GET['idclient']) ? (int)$_GET['idclient'] : 0;
    if (!$idclient) die('Client non spécifié');

    $client = $clientdb->read($idclient);
    if (!$client) die('Client introuvable');

    $achats = $achatdb->getAchatsParClient($idclient); // méthode SQL déjà vue


    class PDF extends FPDF {
        function Header() {
            $this->SetFont('Arial','B',16);
            $this->Cell(0,10,'LISTE ACHATS ',0,1,'C');
            $this->Ln(5);
        }
        function Footer() {
            $this->SetY(-15);
            $this->SetFont('Arial','I',8);
            $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
        }
    }

    $pdf = new PDF();
    $pdf->AddPage('L');
    $pdf->SetFont('Arial','',10);

    // Infos client
    $pdf->Cell(40,6,'Client :',0,0);
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(0,6,iconv('UTF-8','cp1252',$client->nom),0,1);
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(40,6,'Adresse :',0,0);
    $pdf->SetFont('Arial','B',10);
    $pdf->MultiCell(0,6,iconv('UTF-8','cp1252',$client->adresse),0,1);
    $pdf->Ln(8);

    // En-tête du tableau
    $pdf->SetFont('Arial','B',9);
    $pdf->SetFillColor(59,130,246);
    $pdf->SetTextColor(255,255,255);
    $header = ['Produit', 'Quantité', 'PU', 'Montant Total', 'Type Paiement', 'Statut', 'Date'];
    $w = [60, 20, 25, 30, 35, 25, 30];

    foreach ($header as $i => $col) {
        $pdf->Cell($w[$i], 8, $col, 1, 0, 'C', true);
    }
    $pdf->Ln();

    // Corps du tableau
    $pdf->SetFont('Arial','',9);
    $pdf->SetFillColor(245,245,245);
    $pdf->SetTextColor(0,0,0);
    $fill = false;
    $totalGlobal = 0;

    foreach ($achats as $a) {
        $pdf->Cell($w[0], 7, iconv('UTF-8','cp1252', truncateText($a->nom_produit ?? $a->nom)), 'LR', 0, 'L', $fill);
        $pdf->Cell($w[1], 7, $a->quantite, 'LR', 0, 'C', $fill);
        $pdf->Cell($w[2], 7, number_format($a->prix_unitaire, 0, ',', ' '), 'LR', 0, 'R', $fill);
        $montant = $a->quantite * $a->prix_unitaire;
        $pdf->Cell($w[3], 7, number_format($montant, 0, ',', ' '), 'LR', 0, 'R', $fill);
        $pdf->Cell($w[4], 7, ucfirst($a->type_paiement), 'LR', 0, 'C', $fill);
        $pdf->Cell($w[5], 7, ucfirst($a->statut), 'LR', 0, 'C', $fill);
        $pdf->Cell($w[6], 7, $a->date, 'LR', 1, 'C', $fill);
        $totalGlobal += $montant;
        $fill = !$fill;
    }

    $pdf->Cell(array_sum($w), 0, '', 'T');

    // Total général
    $pdf->Ln(10);
    $pdf->SetFont('Arial','B',11);
    $pdf->Cell(150);
    $pdf->Cell(40, 8, 'Total Global :', 0, 0, 'R');
    $pdf->Cell(35, 8, number_format($totalGlobal, 0, ',', ' ').' FCFA', 0, 1, 'R');

    $pdf->Output('I', "Facture_Achats_{$client->nom}.pdf");
    exit;
}

