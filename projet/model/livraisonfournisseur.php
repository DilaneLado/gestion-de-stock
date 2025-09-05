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