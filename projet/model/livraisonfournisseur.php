<?php
    require_once 'Model.php';

    class Livraisonfournisseur extends Model {
        protected $table = 'livre';
        protected $primaryKey = 'idlivre';


      public function ReadAll(){
			$sql = "SELECT P.*,L.*,R.*,F.prenom,F.adresse FROM 
			{$this->table} as P
			LEFT JOIN commande as L on  P.idcommande=L.idcommande
            LEFT JOIN fournisseur as F on  P.idfournisseur=F.idfournisseur
            LEFT JOIN produit as R on  L.id_produit=R.id_produit
			order by P.idlivre desc";
			$req=$this->db->request($sql, null);
			return $this->db->recover($req,false);
		}

public function ReadDetailsFournisseur(){
    $sql = "SELECT P.*, L.*,
  F.idfournisseur, F.prenom, F.adresse,
  R.nom AS nom_produit
FROM livre AS P
JOIN commande AS L ON P.idcommande = L.idcommande
JOIN fournisseur AS F ON P.idfournisseur = F.idfournisseur
JOIN produit AS R ON L.id_produit = R.id_produit
ORDER BY F.idfournisseur, P.idlivre DESC";
    $req = $this->db->request($sql, null);
    return $this->db->recover($req, false);
}


public function ReadLivraisonByFournisseur($idfournisseur){
    $sql = "SELECT 
              C.idcommande,
              P.nom AS nom_produit,
              C.qte,
              C.pu,
              (C.qte * C.pu) AS montant_total,
              L.quantite_livree,
              (C.qte - L.quantite_livree) AS reste_a_livrer,
              L.type_livraison,
              L.type_appro,
              L.date_reception,
              L.statut,
              L.idlivre
            FROM livre AS L
            JOIN commande AS C ON L.idcommande = C.idcommande
            JOIN produit AS P ON C.id_produit = P.id_produit
            WHERE L.idfournisseur = ?
            ORDER BY L.date_reception DESC";
    
    $stmt = $this->db->request($sql, [$idfournisseur]);
    return $this->db->recover($stmt, false);
}


         public function Read($idlivre){
			$sql = "SELECT P.*,L.*,F.prenom,F.adresse FROM 
			{$this->table} as P
			LEFT JOIN commande as L on  P.idcommande=L.idcommande
            LEFT JOIN fournisseur as F on  P.idfournisseur=F.idfournisseur
			where P.idlivre=?";
            $params=array($idlivre);
			$req=$this->db->request($sql, $params);
			return $this->db->recover($req,true);
		}
 
    }
    
?>