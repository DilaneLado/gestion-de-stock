<?php
require_once '../service.php';
require_once '../fpdf/fpdf.php'; 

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


if ($action === 'update') {

     $commande = $_POST['idcommande'] ?? [];
        $idlivre = $_POST['idlivre'];
        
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

    $livraisonfournidb->update($idlivre,$livraisonfournisseur);
    }
    
 $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Livraison Modifier avec succès.'
    );
    header("Location: ../app.php?vue=livraison_fournisseur");
}

if ($action === 'delete') {

    
        $idlivre = $_GET['key'];
  
    $livraisonfournidb->delete($idlivre);
 
    
 $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'Livraison supprimer avec succès.'
    );
    header("Location: ../app.php?vue=livraison_fournisseur");
}




if ($action == 'facture') {

     function truncateText($text, $maxLength = 40) {
        return (mb_strlen($text) > $maxLength) ? mb_substr($text, 0, $maxLength - 3).'...' : $text;
    }
    
    $idfournisseur = isset($_GET['idfournisseur']) ? (int)$_GET['idfournisseur'] : 0;
    if (!$idfournisseur) die('Fournisseur non spécifié');

    $f = $fournisseurdb->read($idfournisseur);
    if (!$f) die('Fournisseur introuvable');

    $livraisons = $livraisonfournidb->ReadLivraisonByFournisseur($idfournisseur);

    class PDF extends FPDF {
        function Header() {
            $this->SetFont('Arial','B',16);
            $this->Cell(0,10,'FACTURE DE LIVRAISON FOURNISSEUR',0,1,'C');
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

    // Infos Fournisseur
    $pdf->Cell(40,6,'Fournisseur :',0,0);
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(0,6,iconv('UTF-8','cp1252',$f->prenom),0,1);
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(40,6,'Adresse :',0,0);
    $pdf->SetFont('Arial','B',10);
    $pdf->MultiCell(0,6,iconv('UTF-8','cp1252',$f->adresse),0,1);
    $pdf->Ln(8);

    // En-tête tableau
    $pdf->SetFont('Arial','B',9);
    $pdf->SetFillColor(59,130,246);
    $pdf->SetTextColor(255,255,255);
    $header = ['Commande', 'Produit', 'Qté Cmd', 'PU', 'Total', 'Qté Livrée', 'Reste', 'Type Livraison', 'Type Appro', 'Date Réception'];
    $w = [25, 45, 15, 20, 25, 25, 20, 35, 35, 30];

    foreach ($header as $i => $col) {
        $pdf->Cell($w[$i], 8, $col, 1, 0, 'C', true);
    }
    $pdf->Ln();

    $pdf->SetFont('Arial','',9);
    $pdf->SetFillColor(245,245,245);
    $pdf->SetTextColor(0,0,0);
    $fill = false;

    $totalGeneral = 0;

    foreach ($livraisons as $l) {
        $pdf->Cell($w[0], 7, $l->idcommande, 'LR', 0, 'C', $fill);
        $pdf->Cell($w[1], 7, iconv('UTF-8','cp1252',truncateText($l->nom_produit)), 'LR', 0, 'L', $fill);
        $pdf->Cell($w[2], 7, $l->qte, 'LR', 0, 'C', $fill);
        $pdf->Cell($w[3], 7, number_format($l->pu, 0, ',', ' '), 'LR', 0, 'R', $fill);
        $pdf->Cell($w[4], 7, number_format($l->montant_total, 0, ',', ' '), 'LR', 0, 'R', $fill);
        $pdf->Cell($w[5], 7, $l->quantite_livree, 'LR', 0, 'C', $fill);
        $pdf->Cell($w[6], 7, $l->reste_a_livrer, 'LR', 0, 'C', $fill);
        $pdf->Cell($w[7], 7, ucfirst($l->type_livraison), 'LR', 0, 'C', $fill);
        $pdf->Cell($w[8], 7, ucfirst($l->type_appro), 'LR', 0, 'C', $fill);
        $pdf->Cell($w[9], 7, $l->date_reception, 'LR', 1, 'C', $fill);

        $fill = !$fill;
        $totalGeneral += $l->montant_total;
    }

    $pdf->Cell(array_sum($w), 0, '', 'T');

    // Total
    $pdf->Ln(10);
    $pdf->SetFont('Arial','B',11);
    $pdf->Cell(150);
    $pdf->Cell(40, 8, 'Total Global :', 0, 0, 'R');
    $pdf->Cell(35, 8, number_format($totalGeneral, 0, ',', ' ').' FCFA', 0, 1, 'R');

    $pdf->Output('I', "Facture_Livraison_{$f->prenom}.pdf");
    exit;
}


?>
