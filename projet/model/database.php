<?php

class Database {
    private $dsn, $username, $password;

    public function __construct() {
        $this->dsn = 'pgsql:host=localhost;dbname=exemple;port=5432';
        $this->username = 'postgres';
        $this->password = 'dilane'; 
    }

    private function chaineConnexion() {
        $pdo = new PDO($this->dsn, $this->username, $this->password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    }

    public function request($sql, $params =null) {
        $pdo = $this->chaineConnexion();
        $req = $pdo->prepare($sql);
        if ($params == null) {
            $req->execute();
        } else {
            $req->execute($params);
        }
        return $req;
    }

    public function recover($req, $one = true) {
        $datas = null;
        $req->setFetchMode(PDO::FETCH_OBJ);
        if ($one) {
            $datas = $req->fetch();
        } else {
            $datas = $req->fetchAll();
        }
        return $datas;
    }

    // // Méthode pour tester la connexion

}


?>