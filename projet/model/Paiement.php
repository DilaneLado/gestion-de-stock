<?php
  require_once 'Model.php';

    class Paiement extends Model {
        protected $table = 'paiement';
        protected $primaryKey = 'idpaiement';
    }

?>