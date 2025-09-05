<?php
    require_once 'Model.php';

    class Paiementfournisseur extends Model {
        protected $table = 'paiement_fournisseur';
        protected $primaryKey = 'idpaiement_fournisseur';

public function ReadByFournisseur($idfournisseur){
    $sql = "SELECT 
              P.idpaiement_fournisseur, P.idcommande, P.montant_total, P.montant_verser,
              (P.montant_total - P.montant_verser) AS reste_a_payer,
              P.statut, P.type_paiement,
              L.qte, L.pu, R.nom AS nom_produit
            FROM {$this->table} AS P
            JOIN commande AS L ON P.idcommande = L.idcommande
            JOIN produit AS R ON L.id_produit = R.id_produit
            WHERE P.idfournisseur = ?
            ORDER BY P.idpaiement_fournisseur";
    $stmt = $this->db->request($sql, [$idfournisseur]);
    return $this->db->recover($stmt, false);
}


public function ReadDetailsParFournisseur(){
    $sql = "SELECT 
  P.*, L.*,
  F.idfournisseur, F.prenom, F.adresse,
  R.nom AS nom_produit
FROM paiement_fournisseur AS P
JOIN commande AS L ON P.idcommande = L.idcommande
JOIN fournisseur AS F ON P.idfournisseur = F.idfournisseur
JOIN produit AS R ON L.id_produit = R.id_produit
ORDER BY F.idfournisseur, P.idpaiement_fournisseur DESC;
";
    $req = $this->db->request($sql, null);
    return $this->db->recover($req, false);
}





public function PaiementsParFournisseur($idcommande){
    $sql = "SELECT pf.idcommande, SUM(pf.montant_verser) AS total_verse, montant_total
FROM paiement_fournisseur pf
JOIN commande c ON pf.idcommande = c.idcommande
WHERE pf.idcommande = ?
GROUP BY pf.idcommande, montant_total
HAVING SUM(pf.montant_verser) = montant_total";
    $params=array($idcommande);
    $req = $this->db->request($sql, null);
    return $this->db->recover($req, false);
}




         public function Read($idpaiement_fournisseur){
			$sql = "SELECT P.*,L.*,F.prenom,F.adresse FROM 
			{$this->table} as P
			LEFT JOIN commande as L on  P.idcommande=L.idcommande
            LEFT JOIN fournisseur as F on  P.idfournisseur=F.idfournisseur
			where P.idpaiement_fournisseur=?";
            $params=array($idpaiement_fournisseur);
			$req=$this->db->request($sql, $params);
			return $this->db->recover($req,true);
		}
 
  

public function getCommandesImpayees($idfournisseur) {
    $sql = "SELECT 
  c.*, 
  p.nom ,
  (c.qte * c.pu - COALESCE((
      SELECT SUM(pf2.montant_verser)
      FROM paiement_fournisseur pf2
      WHERE pf2.idcommande = c.idcommande
  ), 0)) AS reste_a_payer
FROM paiement_fournisseur pf
JOIN commande c ON pf.idcommande = c.idcommande
JOIN produit p ON c.id_produit = p.id_produit
WHERE pf.idfournisseur = ?
  AND (c.qte * c.pu - COALESCE((
      SELECT SUM(pf2.montant_verser)
      FROM paiement_fournisseur pf2
      WHERE pf2.idcommande = c.idcommande
  ), 0)) > 0
  AND c.statut = 'en_attente'
";
    $params = array($idfournisseur);
    $req = $this->db->request($sql, $params);
    return $this->db->recover($req, true);
}


    }  
?>