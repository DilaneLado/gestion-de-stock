<?php 
require_once 'model.php';

class Achat extends Model {
    protected $table = 'achat';
    protected $primaryKey = 'idachat';
public function createWithClientAndProducts(array $clientData, array $achatData, array $produits)
{
    // Charger les dépendances si non définies
    if (!isset($this->clientdb)) {
        require_once 'Client.php';
        $this->clientdb = new Client();
    }
    if (!isset($this->concernedb)) {
        require_once 'ConcerneDB.php';
        $this->concernedb = new Concerne();
    }
    if (!isset($this->produitdb)) {
        require_once 'produit.php';
        $this->produitdb = new Produit();
    }

    // 1. Créer ou récupérer le client
    $idclient = $this->clientdb->createIfNotExists(
        $clientData['nom'],
        $clientData['email'],
        $clientData['adresse'],
        $clientData['telephone']
    );

    if (!$idclient) return false;

  $achatData['idclient'] = $idclient; 

    $idachat = $this->create($achatData);
    if (!$idachat) return false;

    
    foreach ($produits as $p) {
      

        if (!is_array($p)) continue;

        $id_produit = $p['id_produit'] ?? null;
        $quantite   = $p['quantite'] ?? 0;

        if (!$id_produit || $quantite <= 0) continue;

       
      $puObj = $this->produitdb->getPrixUnitaire($id_produit);
     $pu = $puObj->prix_unitaire;


        var_dump($pu);
       $this->concernedb->create([
    'idachat'    => $idachat,
    'id_produit' => $id_produit,
    'quantite'   => $quantite,
    'pu'         => $pu
]);

    }

    return true;
}


public function ReadAll(){
                $sql = "SELECT 
    cl.idclient,
	cl.nom,
    cl.adresse,
    p.nom AS nom_produit,
    p.ref,
    co.quantite,
    (co.quantite * co.pu) AS montant_total,
    a.type_paiement,
    a.statut,
    a.date
FROM achat a
JOIN client cl ON a.idclient = cl.idclient
JOIN concernne co ON a.idachat = co.idachat
JOIN produit p ON co.id_produit = p.id_produit
ORDER BY cl.idclient, a.date DESC";
			$req=$this->db->request($sql, null);
			return $this->db->recover($req,false);
		}

         public function Read($idachat){
			$sql = "SELECT A.*,C.*,T.nom as nomcomplet,T.adresse,T.email,telephone FROM 
			{$this->table} as A
            LEFT JOIN client as T on  A.idclient=T.idclient
            LEFT JOIN produit as C on  .id_produit=C.id_produit
			order by A.idachat=? desc";
            $params=array($idlivre);
			$req=$this->db->request($sql, $params);
			return $this->db->recover($req,true);
		}


public function getAchatsParClient($idclient) {
    $sql = "SELECT 
                a.idachat,
                a.date AS date,
                a.type_paiement,
                a.statut,
                p.id_produit,
                p.nom AS nom_produit,
                co.quantite,
                co.pu AS prix_unitaire
            FROM achat a
            JOIN concernne co ON a.idachat = co.idachat
            JOIN produit p ON co.id_produit = p.id_produit
            WHERE a.idclient = ?
            ORDER BY a.date DESC";

    $req = $this->db->request($sql, [$idclient]);
    return $this->db->recover($req, false); 
}


public function ReadAchatClient() {
    $sql = "SELECT 
        a.idachat,
        a.idclient,
        cl.nom AS nom_client,
        cl.adresse,
        a.date,
        a.type_paiement,
        a.statut,
        co.id_produit,
        p.nom AS nom_produit,
        co.quantite,
        co.pu AS prix_unitaire,
        COALESCE(SUM(pc.montant_verser), 0) AS avance
    FROM achat a
    JOIN client cl ON a.idclient = cl.idclient
    JOIN concernne co ON a.idachat = co.idachat
    JOIN produit p ON co.id_produit = p.id_produit
    LEFT JOIN paiement_client pc ON pc.idachat = a.idachat
    WHERE a.statut = 'en attente'
    GROUP BY 
        a.idachat,
        a.idclient,
        cl.nom,
        cl.adresse,
        a.date,
        a.type_paiement,
        a.statut,
        co.id_produit,
        p.nom,
        co.quantite,
        co.pu";

    $req = $this->db->request($sql, null);
    return $this->db->recover($req, false);
}



}
?>
