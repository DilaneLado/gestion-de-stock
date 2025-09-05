<?php
    require_once 'Model.php';

    class Stock extends Model {
        protected $table = 'mouvementstock';
        protected $primaryKey = 'idmouvement';


      public function ReadAll(){
			$sql = "SELECT P.*,L.* FROM 
			{$this->table} as P
			LEFT JOIN produit as L on  P.id_produit=L.id_produit
			order by P.idmouvement desc";
			$req=$this->db->request($sql, null);
			return $this->db->recover($req,false);
		}

         public function Read($idmouvement){
			$sql = "SELECT P.*,L.* FROM 
			{$this->table} as P
			LEFT JOIN produit as L on  P.id_produit=L.id_produit
			where P.idmouvement=?";
            $params=array($idprix);
			$req=$this->db->request($sql, $params);
			return $this->db->recover($req,true);
		}


    }
    
?>