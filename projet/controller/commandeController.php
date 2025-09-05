<?php
require_once '../service.php';
require_once '../fpdf/fpdf.php'; 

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
     $idfournisseur = $_POST['idfournisseur'];

    // Boucle sur tous les produits du panier
    for ($i = 0; $i < count($produits); $i++) {
        // Construction des données de chaque ligne de commande
        $commandeData = [
            'idgestionnaire' => $idgestionnaire,
            'id_produit' => $produits[$i],
            'idfournisseur' => $idfournisseur,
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
   $idfournisseur = $_POST['idfournisseur'];

   $commandeData = [
    'idgestionnaire' => $_SESSION['profil']->idgestionnaire ?? '',
    'id_produit' => $_POST['idproduit'] ?? '',
    'idfournisseur' => $idfournisseur,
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





if ($action == 'facture') {

    $idfournisseur = isset($_GET['idfournisseur']) ? (int)$_GET['idfournisseur'] : 0;
    if (!$idfournisseur) {
        die('Fournisseur non spécifié');
    }

    // 1. Charge infos fournisseur
    $f = $fournisseurdb->read($idfournisseur);
    if (!$f) {
        die('Fournisseur introuvable');
    }

    // 2. Charge les paiements/commandes liés au fournisseur
    $paiements = $commandedb->ReadBycommandeFournisseur($idfournisseur); // Assure-toi que cette méthode existe

    // 3. Fonction pour tronquer du texte
    function truncateText($text, $maxLength = 40) {
        if (mb_strlen($text) > $maxLength) {
            return mb_substr($text, 0, $maxLength - 3) . '...';
        }
        return $text;
    }

    // 4. Classe PDF
    class PDF extends FPDF {
        function Header() {
            $this->SetFont('Arial', 'B', 16);
            $this->Cell(0, 10, 'BON COMMANDE FOURNISSEUR', 0, 1, 'C');
            $this->Ln(5);
        }

        function Footer() {
            $this->SetY(-15);
            $this->SetFont('Arial', 'I', 8);
            $this->Cell(0, 10, 'Page '.$this->PageNo(), 0, 0, 'C');
        }
    }

    $pdf = new PDF();
    $pdf->AddPage('L');
    $pdf->SetFont('Arial', '', 10);

    // 5. Infos fournisseur
    $pdf->Cell(40, 6, 'Fournisseur :', 0, 0);
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(0, 6, iconv('UTF-8', 'cp1252', $f->prenom), 0, 1);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(40, 6, 'Adresse :', 0, 0);
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->MultiCell(0, 6, iconv('UTF-8', 'cp1252', $f->adresse), 0, 1);
    $pdf->Ln(8);

    // 6. En-tête du tableau
    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetFillColor(59, 130, 246);
    $pdf->SetTextColor(255, 255, 255);

    $header = ['Commande', 'Produit', 'Qté', 'PU', 'Total', 'Statut'];
    $w = [30, 80, 15, 20, 25, 30]; // Largeurs des colonnes

    for ($i = 0; $i < count($header); $i++) {
        $pdf->Cell($w[$i], 8, $header[$i], 1, 0, 'C', true);
    }
    $pdf->Ln();

    // 7. Contenu du tableau
    $pdf->SetFont('Arial', '', 9);
    $pdf->SetFillColor(245, 245, 245);
    $pdf->SetTextColor(0, 0, 0);
    $fill = false;
    $totalMontant = 0;

    foreach ($paiements as $p) {
        $montantLigne = intval($p->qte) * floatval($p->pu);
        $totalMontant += $montantLigne;

        $pdf->Cell($w[0], 7, $p->idcommande, 'LR', 0, 'C', $fill);
        $pdf->Cell($w[1], 7, iconv('UTF-8', 'cp1252', truncateText($p->nom, 60)), 'LR', 0, 'L', $fill);
        $pdf->Cell($w[2], 7, $p->qte, 'LR', 0, 'C', $fill);
        $pdf->Cell($w[3], 7, number_format($p->pu, 0, ',', ' '), 'LR', 0, 'R', $fill);
        $pdf->Cell($w[4], 7, number_format($montantLigne, 0, ',', ' '), 'LR', 0, 'R', $fill);
        $pdf->Cell($w[5], 7, utf8_decode(ucfirst($p->statut)), 'LR', 0, 'C', $fill);
        $pdf->Ln();
        $fill = !$fill;
    }

    // 8. Fin du tableau
    $pdf->Cell(array_sum($w), 0, '', 'T');
    $pdf->Ln(10);

    // 9. Total général
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(70); // marge à gauche
    $pdf->Cell(30, 8, 'Total Montant :', 0, 0, 'R');
    $pdf->Cell(35, 8, number_format($totalMontant, 0, ',', ' ') . ' FCFA', 0, 1, 'R');

    // 10. Sortie du PDF
    ob_clean(); // ⚠️ Très important pour éviter "Some data has already been output"
    $pdf->Output('I', "Facture_Fournisseur_{$f->prenom}.pdf");
    exit;
}


?>







 