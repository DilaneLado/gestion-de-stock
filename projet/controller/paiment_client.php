<?php
require_once '../service.php';

// Instancier le modèle (ex: $produitdb = new ProduitModel();)

$action = $_GET['action'];

if ($action == 'create') {

       $achat = $_POST['idachat'] ?? [];

    for ($i = 0; $i < count($achat); $i++) {
      $paimentData = [
        'idachat' => $achat[$i],
        'type_paiement' => $_POST['type_paiement'],
        'montant_total' =>$_POST['montant_total'],
        'montant_verser' => $_POST['montant_verser'],
        'date' => date('Y-m-d'),
       
    ];

     $paimentclientdb->create($paimentData);
    }
    
   

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'paiment ajouté avec succès.'
    );
    header('Location: ../app.php?vue=paiement_client');
}

if ($action == 'delete') {
    $idpaiement_client = $_GET['key'];

    $paimentclientdb->delete($idpaiement_client);

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'paiement supprimé avec succès.'
    );
    header('Location: ../app.php?vue=paiement_client');
}

if ($action == 'update') {
    $idpaiement_client = $_POST['idpaiement_client'];
    
      $achat = $_POST['idachat'] ?? [];

    for ($i = 0; $i < count($achat); $i++) {
      $paimentData = [
        'idachat' => $achat[$i],
        'montant_total' => $_POST['montant_total'],
        'type_paiement' => $_POST['type_paiement'],
         'montant' => $_POST['montant'],
        'reste_paye' => $_POST['reste_paye'],
        'date' => date('Y-m-d'),
       
    ];

    }
 $paimentclientdb->update($idpaiement_client, $paimentData);
    
   

    $_SESSION['error'] = array(
        'type' => 'success',
        'message' => 'paiment modifié avec succès.'
    );
    header('Location: ../app.php?vue=paiement_client');
}



if ($action == 'facture') {

    $idfournisseur = isset($_GET['idfournisseur']) ? (int)$_GET['idfournisseur'] : 0;
    if (!$idfournisseur) {
        die('Fournisseur non spécifié');
    }

    // 2. Charge infos fournisseur
    $f = $fournisseurdb->read($idfournisseur);
    if (!$f) {
        die('Fournisseur introuvable');
    }

    // 3. Charge les paiements détaillés
    $paiements = $paimentclientdb->ReadByClient($idclient);

    // Fonction utilitaire pour tronquer le texte
    function truncateText($text, $maxLength = 40) {
        if (mb_strlen($text) > $maxLength) {
            return mb_substr($text, 0, $maxLength - 3) . '...';
        }
        return $text;
    }

    // 4. Génère le PDF
    class PDF extends FPDF {
        // En‑tête
        function Header() {
            $this->SetFont('Arial','B',16);
            $this->Cell(0,10,'FACTURE CLIENT',0,1,'C');
            $this->Ln(5);
        }

        // Pied de page
        function Footer() {
            $this->SetY(-15);
            $this->SetFont('Arial','I',8);
            $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
        }
    }

    $pdf = new PDF();
    $pdf->AddPage('L'); // Paysage
    $pdf->SetFont('Arial','',10);

    // Infos fournisseur
    $pdf->Cell(40,6,'Client :',0,0);
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(0,6,iconv('UTF-8','cp1252',$f->nom),0,1);
    $pdf->SetFont('Arial','',10);
    $pdf->Cell(40,6,'Adresse :',0,0);
    $pdf->SetFont('Arial','B',10);
    $pdf->MultiCell(0,6,iconv('UTF-8','cp1252',$f->adresse),0,1);
    $pdf->Ln(8);

    // Table header
    $pdf->SetFont('Arial','B',9);
    $pdf->SetFillColor(59,130,246);
    $pdf->SetTextColor(255,255,255);
    $header = ['achat', 'Produit', 'Qté', 'PU', 'Total', 'Payé', 'Reste', 'Statut', 'Type Paiement'];
    $w = [30, 80, 15, 20, 25, 25, 25, 30, 30]; // Largeurs adaptées

    for ($i = 0; $i < count($header); $i++) {
        $pdf->Cell($w[$i], 8, $header[$i], 1, 0, 'C', true);
    }
    $pdf->Ln();

    // Corps du tableau
    $pdf->SetFont('Arial','',9);
    $pdf->SetFillColor(245,245,245);
    $pdf->SetTextColor(0,0,0);
    $fill = false;

    $totalMontant = 0;
    $totalPaye = 0;
    $totalReste = 0;

    foreach ($paiements as $p) {
        $pdf->Cell($w[0],7,$p->idachat, 'LR',0,'C',$fill);
        $pdf->Cell($w[1],7,iconv('UTF-8','cp1252',truncateText($p->nom_produit, 60)), 'LR',0,'L',$fill);
        $pdf->Cell($w[2],7,$p->qte, 'LR',0,'C',$fill);
        $pdf->Cell($w[3],7,number_format($p->pu,0,',',' '), 'LR',0,'R',$fill);
        $pdf->Cell($w[4],7,number_format($p->montant_total,0,',',' '), 'LR',0,'R',$fill);
        $pdf->Cell($w[5],7,number_format($p->montant_verser,0,',',' '), 'LR',0,'R',$fill);
        $pdf->Cell($w[6],7,number_format($p->reste_a_payer,0,',',' '), 'LR',0,'R',$fill);
       $pdf->Cell($w[7],7, utf8_decode(ucfirst($p->statut)), 'LR',0,'C',$fill);
        $pdf->Cell($w[8],7, ucfirst($p->type_paiement), 'LR',0,'C',$fill);
        $pdf->Ln();
        $fill = !$fill;

        $totalMontant += $p->montant_total;
        $totalPaye += $p->montant_verser;
        $totalReste += $p->reste_a_payer;
    }
    // Ligne de fermeture du tableau
    $pdf->Cell(array_sum($w),0,'','T');

    // Totaux en bas
    $pdf->Ln(10);
    $pdf->SetFont('Arial','B',11);
    $pdf->Cell(70); // espace à gauche pour aligner à droite
    $pdf->Cell(30,8,'Total Montant :',0,0,'R');
    $pdf->Cell(35,8,number_format($totalMontant,0,',',' ').' FCFA',0,1,'R');

    $pdf->Cell(70);
    $pdf->Cell(30,8,'Total Payer :',0,0,'R');
    $pdf->Cell(35,8,number_format($totalPaye,0,',',' ').' FCFA',0,1,'R');

    $pdf->Cell(70);
    $pdf->Cell(30,8,'Reste a Payer :',0,0,'R');
    $pdf->Cell(35,8,number_format($totalReste,0,',',' ').' FCFA',0,1,'R');

    $pdf->Output('I', "Facture_Fournisseur_{$f->nom}.pdf");
    exit;
}
?>
