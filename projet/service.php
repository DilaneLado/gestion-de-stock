<?php

session_start();

    require_once 'model/produit.php';
    require_once 'package.php';
    require_once 'model/produit.php';
    require_once 'model/gestionnaire.php';
    require_once 'model/client.php';
    require_once 'model/fournisseur.php';
    require_once 'model/livraison.php';
    require_once 'model/produitDetail.php';
    require_once 'model/produitGros.php';
    require_once 'model/achat.php';
    require_once 'model/commande.php';
    require_once 'model/livraison.php';
    require_once 'model/prixClient.php';
    require_once 'model/conditionnement.php';
    require_once 'model/fractionnement.php';
    require_once 'model/paimentfournisseur.php';
    require_once 'model/livraisonfournisseur.php';
    require_once 'model/stock.php';
    require_once 'model/paimentclient.php';
    require_once 'model/produitderive.php';
    require_once 'model/operation.php';
    require_once 'model/ConcerneDB.php';


$concernedb=new Concerne();
$operationdb=new Operation();
$derivedb=new ProduitDerive();    
$paimentclientdb = new PaiementClient();
$stockdb= new Stock ();
$livraisonfournidb =new  Livraisonfournisseur();
$paimentdb=new Paiementfournisseur();    
$condidb=new Conditionnement(); 
$fractdb=new Fractionnement();
$userdb = new Gestionnaire();
$produitdb = new Produit();
$achatdb = new Achat();
$fournisseurdb = new Fournisseur();
$clientdb = new Client();
$commandedb = new Commande();
$prixclientdb = new PrixClient();
$package = new Package();


?>