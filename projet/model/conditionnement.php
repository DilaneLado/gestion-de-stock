<?php
    require_once 'Model.php';

    class Conditionnement extends Model {
        protected $table = 'conditionnement';
        protected $primaryKey = 'idcondi';


      public function ReadAll(){
			$sql = "SELECT P.*,L.nom FROM 
			{$this->table} as P
			LEFT JOIN produit as L on  P.id_produit=L.id_produit
			order by P.id_produit desc";
			$req=$this->db->request($sql, null);
			return $this->db->recover($req,false);
		}

         public function Read($idcondi){
			$sql = "SELECT P.*,L.nom FROM 
			{$this->table} as P
			LEFT JOIN produit as L on  P.id_produit=L.id_produit
			where P.idcondi=?";
            $params=array($idcondi);
			$req=$this->db->request($sql, $params);
			return $this->db->recover($req,true);
		}
 
    }
    
?>