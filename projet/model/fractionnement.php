<?php
require_once 'Model.php';

class Fractionnement extends Model {
    protected $table = 'fractionnement';
    protected $primaryKey = 'id';

    public function ReadAll() {
        $sql = "SELECT P.*, L.*, C.* 
                FROM {$this->table} AS P
                LEFT JOIN produit AS L ON P.id_produit_parent = L.id_produit
                LEFT JOIN conditionnement AS C ON P.idcondi = C.idcondi
                ORDER BY P.id_produit_parent DESC";
        $req = $this->db->request($sql, null);
        return $this->db->recover($req, false);
    }

    public function Read($id) {
        $sql = "SELECT P.*, L.* 
                FROM {$this->table} AS P
                LEFT JOIN produit AS L ON P.id_produit_parent = L.id_produit
                WHERE P.idcondi = ?";
        $params = array($id);
        $req = $this->db->request($sql, $params);
        return $this->db->recover($req, true);
    }

    public function create($data) {
        $sql = "INSERT INTO {$this->table} (id_produit_parent, idcondi, quantite_parent) VALUES (?, ?, ?)";
        $params = array($data['id_produit_parent'], $data['idcondi'], $data['quantite_parent']);
        $req = $this->db->request($sql, $params);
        return $req;
    }
}
?>