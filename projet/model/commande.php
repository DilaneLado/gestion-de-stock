<?php
    require_once 'Model.php';

class Commande extends Model {
    protected $table = 'commande';
    protected $primaryKey = 'idcommande';

public function ReadBycommandeFournisseur($idfournisseur){
    $sql = "SELECT P.*, F.idfournisseur, F.prenom, F.adresse,R.*
FROM commande AS P
JOIN fournisseur AS F ON P.idfournisseur = F.idfournisseur
JOIN produit AS R ON P.id_produit = R.id_produit
            WHERE P.idfournisseur = ?
            ORDER BY P.idcommande";
    $stmt = $this->db->request($sql, [$idfournisseur]);
    return $this->db->recover($stmt, false);
}


public function ReadDetailsCommande(){
    $sql = "SELECT P.*, F.idfournisseur, F.prenom, F.adresse,
  R.nom AS nom_produit
FROM commande AS P
JOIN fournisseur AS F ON P.idfournisseur = F.idfournisseur
JOIN produit AS R ON P.id_produit = R.id_produit
ORDER BY F.idfournisseur, P.idcommande DESC;
";
    $req = $this->db->request($sql, null);
    return $this->db->recover($req, false);
}

public function ReadCommande(){
    $sql = "SELECT 
    C.idcommande,
    C.idfournisseur,
    C.id_produit,
    C.qte,
    C.pu,
    C.date,
    C.statut,
    F.idfournisseur, 
    F.nom AS nom_fournisseur, 
    F.adresse,
    P.nom AS nom_produit,
    COALESCE(SUM(PF.montant_verser), 0) AS avance
FROM commande C
JOIN fournisseur F ON C.idfournisseur = F.idfournisseur
JOIN produit P ON C.id_produit = P.id_produit
LEFT JOIN paiement_fournisseur PF ON PF.idcommande = C.idcommande
WHERE C.statut = 'en_attente'
GROUP BY 
    C.idcommande,
    C.idfournisseur,
    C.id_produit,
    C.qte,
    C.pu,
    C.date,
    C.statut,
    F.idfournisseur,
    F.nom,
    F.adresse,
    P.nom
";
    $req = $this->db->request($sql, null);
    return $this->db->recover($req, false);
}


}

?>