<?php
require_once 'Model.php';

class Client extends Model {
    protected $table = 'client';
    protected $primaryKey = 'idclient';

    // 🔹 1. Lire uniquement les clients permanents
    public function getPermanents() {
        $sql = "SELECT * FROM {$this->table} WHERE statut = 'permanent'";
        $stmt = $this->db->request($sql);
        return $this->db->recover($stmt, false);
    }

       public function ReadP($idclient) {
        $sql = "SELECT * FROM {$this->table} WHERE statut = 'permanent' AND idclient=?";
        $params = array($idclient);
        $stmt = $this->db->request($sql,$params);
        return $this->db->recover($stmt, true);
    }



    // 🔹 2. Rechercher un client par nom ou téléphone (cas occasionnels)
    public function findByNomOrTelephone($nom,$email, $telephone) {
        $sql = "SELECT * FROM {$this->table} WHERE LOWER(nom) = LOWER(:nom) OR telephone = :telephone OR email=:email";
        $params =array($nom,$email,$telephone);
        $stmt = $this->db->request($sql, $params);
        return $this->db->recover($stmt,true);
    }


    public function createIfNotExists($nom,$email,$adresse, $telephone) {
        $existingClient = $this->findByNomOrTelephone($nom,$email, $telephone);

        if ($existingClient) {
            return $existingClient->idclient; // Déjà en base
        }

        $data = [
            'nom' => $nom,
            'telephone' => $telephone,
            'email' => $email,
            'adresse' => $adresse,
            'statut' => 'occasionnel' 
        ];
        return $this->create($data); 
    }
}


?>