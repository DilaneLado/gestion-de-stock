<?php
require_once 'Model.php';

class Operation extends Model {
    protected $table = 'operation_compte';
    // protected $primaryKey = 'idoperation';


        public function ReadAll(){
			$sql = "SELECT O.*,C.*,F.*,L.* FROM 
			{$this->table} as O
            LEFT JOIN paiement_fournisseur as F on  O.idpaiement_fournisseur=F.idpaiement_fournisseur
            LEFT JOIN paiement_client as C on  O.idpaiement_client=C.idpaiement_client
            LEFT JOIN compte_structure as L on  O.idcompte=L.idcompte
			order by O.idoperation desc";
			$req=$this->db->request($sql, null);
			return $this->db->recover($req,false);
		}

      public function Compte(){
    $sql = "SELECT * FROM compte_structure LIMIT 1";  // un seul compte
    $req = $this->db->request($sql, null);
    return $this->db->recover($req, false);  // false = un seul objet
}


}