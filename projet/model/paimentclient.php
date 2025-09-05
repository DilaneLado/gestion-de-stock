<?php
    require_once 'Model.php';

    class PaiementClient extends Model {
        protected $table = 'paiement_client';
        protected $primaryKey = 'idpaiement_client';


      public function ReadAll(){
			$sql = "SELECT P.*,L.*,R.*,F.nom as nomcomplet,F.adresse,F.telephone FROM 
			{$this->table} as P
			LEFT JOIN achat as L on  P.idachat=L.idachat
            LEFT JOIN client as F on  L.idclient=F.idclient
            LEFT JOIN produit as R on  L.id_produit=R.id_produit
			order by P.idpaiement_client desc";
			$req=$this->db->request($sql, null);
			return $this->db->recover($req,false);
		}

         public function Read($idpaiement_client){
			$sql = "SELECT P.*,L.*,F.prenom,F.adresse FROM 
			{$this->table} as P
			LEFT JOIN achat as L on  P.idachat=L.idachat
            LEFT JOIN client as F on  P.idclient=F.idclient
			where P.idpaiement_client=?";
            $params=array($idpaiement_client);
			$req=$this->db->request($sql, $params);
			return $this->db->recover($req,true);
		}


		public function ReadByClient($idclient){
    $sql = "SELECT 
              P.idpaiement_client, P.idachhat, P.montant_total, P.montant_verser,
              (P.montant_total - P.montant_verser) AS reste_a_payer,
              P.statut, P.type_paiement,
              L.qte, L.pu, R.nom AS nom_produit
            FROM {$this->table} AS P
            JOIN achhat AS L ON P.idachhat = L.idachhat
            JOIN produit AS R ON L.id_produit = R.id_produit
            WHERE P.idclient = ?
            ORDER BY P.idpaiement_client";
    $stmt = $this->db->request($sql, [$idclient]);
    return $this->db->recover($stmt, false);
}
public function ReadDetailsParClient(){
    $sql = "SELECT 
                pc.*,
                c.idclient,
                c.nom AS nom_client,
				c.adresse,
                a.idachat,
                a.date AS date_achat,
                p.nom AS nom_produit,
				co.quantite,
				co.pu
            FROM paiement_client pc
            JOIN achat a ON pc.idachat = a.idachat
            JOIN client c ON a.idclient = c.idclient
            JOIN concernne co ON a.idachat = co.idachat
            JOIN produit p ON co.id_produit = p.id_produit
            ORDER BY pc.date DESC
";
    $req = $this->db->request($sql, null);
    return $this->db->recover($req, false);
}
 
    }
    
?>