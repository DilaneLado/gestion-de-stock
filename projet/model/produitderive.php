<?php 

require_once 'Model.php';

class ProduitDerive extends Model {
    protected $table = 'produit_fils';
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
}


?>