<?php

/***********Gestion des services**************/
	require_once 'service.php';
	// /***********Fin Gestion des services**************/

	/*************Gestion des erreurs*************/
      if(isset($_SESSION['error'] )== true){
      $package->getErrorMessage($_SESSION['error']);
      unset($_SESSION['error']);
      }
    //   /*************Fin Gestion des erreurs*******/

      
	/*************Gestion des profils*************/
	if(!isset($_SESSION['profil'] )== true){
		$_SESSION['error']= array(
			'type' => 'danger',
			'message' => 'Tentative de connexion malveillante.'
		);
      header('Location:index.php');
      }
    //  /*************Fin Gestion des profils*************/


	/***********Gestion de la vue*****************/
	$vue = null;
	if(isset($_GET['vue']) == true){
		$vue = $_GET['vue'];
	}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>StockApp - Tableau de bord</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Tableau de bord pour la gestion de stock et des commandes" />
    
    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="style/line.css">
    
    <!-- <link rel="stylesheet" href="style/line.css"> -->
    
    <style>
        body {
           
    font-family: Arial, sans-serif;
   
    justify-content: center;
    align-items: center;
    max-height:150vh;
    background-image:linear-gradient(rgba(0, 0, 0, 0.43),rgba(0, 0, 0, 0.52)),url('image/leo.jpeg');
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
   
      font-family: Arial, sans-serif;
      color: #f1f1f1;
}
        
        .sidebar {
            position: fixed;
            top: 56px; /* en dessous navbar */
            bottom: 0;
            left: 0;
            width: 220px;
            padding-top: 1rem;
            background-color: #343a40;
            color: #fff;
            overflow-y: auto;
        }
        .sidebar .nav-link {
            color: #adb5bd;
        }
        .sidebar .nav-link.active, 
        .sidebar .nav-link:hover {
            color: #fff;
            background-color: #495057;
        }
        .main-content {
            margin-left: 220px;
            padding: 1rem;
            margin-top:5%;
            min-height: calc(100vh - 56px);
        }
        @media (max-width: 768px) {
            .sidebar {
                left: -220px;
                transition: left 0.3s ease;
                z-index: 1040;
            }
            .sidebar.show {
                left: 0;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar fixe en haut -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <button class="btn btn-dark d-lg-none me-2" id="btnToggleSidebar">
                <i class="bi bi-list fs-3"></i>
            </button>
            <a class="navbar-brand fw-bold" href="app.php?vue=home">
                <i class="bi bi-box-seam me-1"></i> StockApp
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUserMenu" aria-controls="navbarUserMenu" aria-expanded="false" aria-label="Toggle user menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarUserMenu">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i> <?php echo $_SESSION['profil']->nom ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="app.php?vue=parametre"><i class="bi bi-gear me-1"></i> Paramètres</a></li>
                            <li><hr class="dropdown-divider" /></li>
                            <li><a class="dropdown-item text-danger" href="controller/logout.php"><i class="bi bi-box-arrow-right me-1"></i> Déconnexion</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
      

            <!-- gestion de la vue de l admin -->


      

         <ul class="nav flex-column px-2">
    <li class="nav-item">
        <a class="nav-link <?= $vue === null || $vue === 'home' ? 'active' : '' ?>" href="app.php?vue=home">
            <i class="bi bi-speedometer2 me-2"></i> Tableau de bord
        </a>
    </li>

      <li class="nav-item">
        <a class="nav-link <?= $vue === 'compte' ? 'active' : '' ?>" href="app.php?vue=compte">
            <i class="bi bi-boxes me-2"></i> Compte Structure
        </a>
    </li>
 <!-- PRODUIT -->
<li class="nav-item">
        <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#produitMenu" role="button" aria-expanded="false" aria-controls="produitMenu">
            <span><i class="bi bi-shop me-2"></i> Produits</span>
            <i class="bi bi-chevron-down small"></i>
        </a>
        <div class="collapse <?= in_array($vue, ['produit', 'derive']) ? 'show' : '' ?>" id="produitMenu">
            <ul class="nav flex-column ms-3">
                <li><a class="nav-link <?= $vue === 'produit' ? 'active' : '' ?>" href="app.php?vue=produit"> Produits Source</a></li>
                <li><a class="nav-link <?= $vue === 'derive' ? 'active' : '' ?>" href="app.php?vue=derive">Produits Derive </a></li>
                
    </li>
            </ul>
        </div>
    </li>



    <!-- FOURNISSEUR -->
    <li class="nav-item">
        <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#fournisseurMenu" role="button" aria-expanded="false" aria-controls="fournisseurMenu">
            <span><i class="bi bi-truck me-2"></i> Fournisseurs</span>
            <i class="bi bi-chevron-down small"></i>
        </a>
        <div class="collapse <?= in_array($vue, ['fournisseur', 'paiement_fournisseur', 'livraison_fournisseur','commande']) ? 'show' : '' ?>" id="fournisseurMenu">
            <ul class="nav flex-column ms-3">
                <li><a class="nav-link <?= $vue === 'fournisseur' ? 'active' : '' ?>" href="app.php?vue=fournisseur">Liste Fournisseurs</a></li>
                  <li><a class="nav-link <?= $vue === 'commande' ? 'active' : '' ?>" href="app.php?vue=commande">Commandes</a>
                <li><a class="nav-link <?= $vue === 'paiement_fournisseur' ? 'active' : '' ?>" href="app.php?vue=paiement_fournisseur">Paiements Fournisseurs</a></li>
                <li><a class="nav-link <?= $vue === 'livraison_fournisseur' ? 'active' : '' ?>" href="app.php?vue=livraison_fournisseur">Livraisons Fournisseurs</a></li>
               
    </li>
            </ul>
        </div>
    </li>

    <!-- CLIENT -->
    <li class="nav-item">
        <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#clientMenu" role="button" aria-expanded="false" aria-controls="clientMenu">
            <span><i class="bi bi-person-lines-fill me-2"></i> Clients</span>
            <i class="bi bi-chevron-down small"></i>
        </a>
        <div class="collapse <?= in_array($vue, ['client', 'achat', 'paiement_client','prixclient']) ? 'show' : '' ?>" id="clientMenu">
            <ul class="nav flex-column ms-3">
                <li><a class="nav-link <?= $vue === 'client' ? 'active' : '' ?>" href="app.php?vue=client">Liste Clients</a></li>
                <li><a class="nav-link <?= $vue === 'achat' ? 'active' : '' ?>" href="app.php?vue=achat">Achats Clients</a></li>
                <li><a class="nav-link <?= $vue === 'paiement_client' ? 'active' : '' ?>" href="app.php?vue=paiement_client">Paiements Clients</a></li>
                <li> <a class="nav-link <?= $vue === 'prixclient' ? 'active' : '' ?>" href="app.php?vue=prixclient"> Prix Par Client </a>
    </li>
            </ul>
        </div>
    </li>

    <!-- AUTRES SECTIONS -->
   
    <li class="nav-item">
        <a class="nav-link <?= $vue === 'stock' ? 'active' : '' ?>" href="app.php?vue=stock">
            <i class="bi bi-boxes me-2"></i> Gestion de stock
        </a>
    </li>

     <li class="nav-item">
        <a class="nav-link <?= $vue === 'operation' ? 'active' : '' ?>" href="app.php?vue=operation">
            <i class="bi bi-boxes me-2"></i> Operation Compte
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="rapport.html">
            <i class="bi bi-bar-chart me-2"></i> Rapports
        </a>
    </li>
   
    <li class="nav-item">
        <a class="nav-link <?= $vue === 'condi' ? 'active' : '' ?>" href="app.php?vue=condi">
            <i class="bi bi-box me-2"></i> Conditionnements
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $vue === 'fract' ? 'active' : '' ?>" href="app.php?vue=fract">
            <i class="bi bi-layers-half me-2"></i> Fractionnements
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $vue === 'utilisateur' ? 'active' : '' ?>" href="app.php?vue=utilisateur">
            <i class="bi bi-people me-2"></i> Utilisateurs
        </a>
    </li>

    <li class="nav-divider mt-3 mb-2 border-top border-secondary"></li>
    <li class="nav-item">
        <a class="nav-link <?= $vue === 'parametre' ? 'active' : '' ?>" href="app.php?vue=parametre">
            <i class="bi bi-gear me-2"></i> Paramètres
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link text-danger" href="controller/logout.php">
            <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
        </a>
    </li>
</ul>




    </nav>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <?php
            if ($vue === null || $vue === 'home') {
            include('views/home.php');
            } elseif ($vue === 'produit') {
              
                include('views/produit/index.php');
            } elseif ($vue === 'create_produit') {
                include('views/produit/create.php');
            } elseif ($vue === 'update_produit') {
                include('views/produit/update.php');
            }
            elseif ($vue === 'utilisateur') {
                include('views/utilisateur/index.php');
            } elseif ($vue === 'create_utilisateur') {
                include('views/utilisateur/create.php');
            } elseif ($vue === 'update_utilisateur') {
                include('views/utilisateur/update.php');
            }

             elseif ($vue === 'fournisseur') {
                include('views/fournisseur/index.php');
            } elseif ($vue === 'create_fournisseur') {
                include('views/fournisseur/create.php');
            } elseif ($vue === 'update_fournisseur') {
                include('views/fournisseur/update.php');
            }

            elseif ($vue === 'commande') {
                include('views/commande/index.php');
            } elseif ($vue === 'create_commande') {
                include('views/commande/create.php');
            } elseif ($vue === 'update_commande') {
                include('views/commande/update.php');
            }

              elseif ($vue === 'prixclient') {
                include('views/prixproduitclient/index.php');
            } elseif ($vue === 'create_prixclient') {
                include('views/prixproduitclient/create.php');
            } elseif ($vue === 'update_prixclient') {
                include('views/prixproduitclient/update.php');
            }

               elseif ($vue === 'condi') {
                include('views/conditionnement/index.php');
            } elseif ($vue === 'create_condi') {
                include('views/conditionnement/create.php');
            } elseif ($vue === 'update_condi') {
                include('views/conditionnement/update.php');
            }

                 elseif ($vue === 'fract') {
                include('views/fractionnement/index.php');
            } elseif ($vue === 'create_fract') {
                include('views/fractionnement\create.php');
            } elseif ($vue === 'update_fract') {
                include('views/fractionnement/update.php');
            }

               elseif ($vue === 'paiement_fournisseur') {
                include('views\paimentfournisseur\index.php');
            } elseif ($vue === 'create_paiement_fournisseur') {
                include('views/paimentfournisseur/create.php');
            } elseif ($vue === 'update_paiement_fournisseur') {
                include('views/paimentfournisseur/update.php');
            }elseif ($vue === 'completer') {
                include('views/paimentfournisseur/completer.php');
            }
            
            

                  elseif ($vue === 'livraison_fournisseur') {
                include('views\livraisonforunisseur\index.php');
            } elseif ($vue === 'create_livraison_fournisseur') {
                include('views/livraisonforunisseur/create.php');
            } elseif ($vue === 'update_livraison_fournisseur') {
                include('views/livraisonforunisseur/update.php');
            }

            elseif ($vue === 'stock') {
                include('views\mouvementstock\index.php');
            } elseif ($vue === 'operation') {
                include('views\mouvementstock\operation.php');
            }
             elseif ($vue === 'compte') {
                include('views\mouvementstock\compte.php');
            }



                   elseif ($vue === 'client') {
                include('views\client\index.php');
            } elseif ($vue === 'create_client') {
                include('views/client/create.php');
            } elseif ($vue === 'update_client') {
                include('views/client/update.php');
            }

            
                   elseif ($vue === 'achat') {
                include('views\achat\index.php');
            } elseif ($vue === 'create_achat') {
                include('views/achat/create.php');
            } elseif ($vue === 'update_achat') {
                include('views/achat/update.php');
            }
            elseif ($vue === 'typeachat') {
                include('views\achat\typesachat.php');
               
            }

             elseif ($vue === 'achatgros') {
                include('views\achat\typeachat\engros\existclient.php');
            }
             elseif ($vue === 'achatdetail') {
                include('views\achat\typeachat\detail\existclient.php');
            }
             elseif ($vue === 'newachatdetail') {
                include('views\achat\typeachat\detail\newclient.php');
            }
             elseif ($vue === 'newachatgros') {
                include('views\achat\typeachat\engros\newclient.php');
            }

            


                  elseif ($vue === 'paiement_client') {
                include('views\paimentclient\index.php');
            } elseif ($vue === 'create_paimentclient') {
                include('views\paimentclient\create.php');
            } elseif ($vue === 'update_paimentclient') {
                include('views/paimentclient/update.php');
            }


                 elseif ($vue === 'derive') {
                include('views\produit_fils/index.php');
            } elseif ($vue === 'create_derive') {
                include('views\produit_fils\create.php');
            } elseif ($vue === 'update_derive') {
                include('views/produit_fils/update.php');
            }


           

            // 
            // autres vues possibles...
        ?>
    </div>

    <!-- Bootstrap JS Bundle + Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    

    <script src="script/index.js"></script>

    <script>
        // Toggle sidebar on mobile
        document.getElementById('btnToggleSidebar').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
    </script>
</body>
</html>
