<?php
require_once '../service.php';
$_SESSION['error']= array(
    'type'=>'warning',
    'message'=>'Aurevoir'
);
header('Location: ../index.php');

?>