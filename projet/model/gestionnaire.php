<?php
require_once 'model.php';

class Gestionnaire extends Model {
    protected $table = 'gestionnaire';
    protected $primaryKey = 'idgestionnaire';


    public function connexion($email, $password) {
        $sql = "SELECT * FROM {$this->table} WHERE email = ? AND password = ?";
        $params =array($email, $password);
        $req = $this->db->request($sql,$params);
        return $this->db->recover($req, true); // récupère un seul résultat ou false
    }



      public function readRole($role) {
        $sql = "SELECT * FROM {$this->table} WHERE role = ?";
        $params =array($role);
        $req = $this->db->request($sql,$params);
        return $this->db->recover($req, false); // plusieurs résultats possibles
    }
}
?>
