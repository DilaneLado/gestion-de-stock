<?php
    require_once 'Model.php';

    class PrixClient extends Model {
        protected $table = 'prix_produit_client';
        protected $primaryKey = 'idprix';


      public function ReadAll(){
			$sql = "SELECT P.*,L.* FROM 
			{$this->table} as P
			LEFT JOIN produit as L on  P.id_produit=L.id_produit
			order by P.id_produit desc";
			$req=$this->db->request($sql, null);
			return $this->db->recover($req,false);
		}

         public function Read($idprix){
			$sql = "SELECT P.*,L.* FROM 
			{$this->table} as P
			LEFT JOIN produit as L on  P.id_produit=L.id_produit
			where P.idprix=?";
            $params=array($idprix);
			$req=$this->db->request($sql, $params);
			return $this->db->recover($req,true);
		}
		
public function getPrixUnitaire($id_produit){
    $sql = "SELECT L.prix_unitaire FROM 
            {$this->table} as P
            LEFT JOIN produit as L on  P.id_produit=L.id_produit
            WHERE P.id_produit=?";
    $params = array($id_produit);
    $req = $this->db->request($sql, $params);
    return $this->db->recover($req, true);
    
}





    }
    
?>