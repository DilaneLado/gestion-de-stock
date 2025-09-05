<?php 

require_once 'Model.php';

class Produit extends Model {
    protected $table = 'produit';
    protected $primaryKey = 'id_produit';

    // Compter tous les produits
 	public function countproduit(){
			$sql = "SELECT COUNT(*) AS nombre FROM {$this->table}";
			$req=$this->db->request($sql, null);
			return $this->db->recover($req, true);

		}

    // Compter les produits en rupture (quantité <= 0)
    public function countRuptures() {
            $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE quantite_finale <= 0";
            $req=$this->db->request($sql, null);
			return $this->db->recover($req, true);
    }

    // Compter les produits ajoutés aujourd’hui
    public function countToday() {
        $today = date('Y-m-d');
        $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE DATE(date) = ?";
        $req = $this->db->request($sql, [$today]);
       return $this->db->recover($req, true);
       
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