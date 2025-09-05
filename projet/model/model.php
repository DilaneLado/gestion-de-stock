<?php
require_once 'database.php';

abstract class Model {
    protected $table;
    protected $primaryKey='id';
    protected $db;

    public function __construct() {
        $this->db = new Database();
    }

   public function create(array $data) {
    $columns = implode(', ', array_keys($data));
    $placeholders = ':' . implode(', :', array_keys($data));

    $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
    $this->db->request($sql, $data);

     try {
        return $this->db->lastInsertId();
    } catch (PDOException $e) {
        return null; // ou false, ou ne rien retourner
    }
}


    public function readAll() {
        $sql = "SELECT * FROM {$this->table}";
        $stmt = $this->db->request($sql);
        return $this->db->recover($stmt, false); // Récupérer toutes les données
    }

    public function read($id) {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->request($sql, ['id' => $id]);
        return $this->db->recover($stmt);
    }

    public function update($id, array $data) {
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "$key = :$key";
        }
        $set = implode(', ', $set);

        $sql = "UPDATE {$this->table} SET $set WHERE {$this->primaryKey} = :id";
        $data['id'] = $id; // Ajoute l'ID aux données
        $stmt = $this->db->request($sql, $data);

        return $stmt->rowCount() > 0;
    }

    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->request($sql, ['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}
?>