<?php
class Database {
    private $dsn, $username, $password;
    private $pdo; // ✅ Connexion PDO persistante

    public function __construct() {
        $this->dsn = 'pgsql:host=localhost;dbname=exemple;port=5432';
        $this->username = 'postgres';
        $this->password = 'dilane'; 
        $this->connect(); 
    }

    private function connect() {
        $this->pdo = new PDO($this->dsn, $this->username, $this->password);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function request($sql, $params = null) {
        $req = $this->pdo->prepare($sql);
        $req->execute($params);
        return $req;
    }

    public function recover($req, $one = true) {
        $req->setFetchMode(PDO::FETCH_OBJ);
        return $one ? $req->fetch() : $req->fetchAll();
    }

    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }
}
