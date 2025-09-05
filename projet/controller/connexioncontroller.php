<?php 


	require_once '../service.php';

	$email=$_POST['email'];
	$password=$_POST['password'];

	$user=$userdb->connexion($email,$password);

	if ($user==true) {

		$_SESSION['profil']= $user;
		$_SESSION['error']= array(
			'type' => 'info',
			'message' => 'Bienvenue  '.$user->nom
		);
		header('Location: ../app.php');

	}
	else {
	
		$_SESSION['error']= array(
			'type'=>'warning',
			'message'=>'Echec de connexion'
		);
		header('Location: ../index.php');
		
	}

	
 ?>