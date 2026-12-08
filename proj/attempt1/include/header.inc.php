<?php
//--repris au tp7 avec Mme Jouin pour le header--//

// Calcul du chemin relatif vers la racine du site
// afin que header.inc.php fonctionne depuis n'importe quel sous-dossier.
$depth = substr_count(
    str_replace($_SERVER['DOCUMENT_ROOT'], '', $_SERVER['SCRIPT_FILENAME']),
    '/'
)-2; 
$root = str_repeat('../', $depth);
?>

<!DOCTYPE html>
<HTML lang='fr'>
    <head>  

        <!--mettre le liens pour afficher l'icone du site sur l'onglet-->

        <link rel="shortcut icon" type="image/png" herf="icon/Crochet_icon.png" >
        
        <!--récupérer les class bootstrap-->

        <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65"
        crossorigin="anonymous">
        
        <!--récupérer la police depuis google-font pour mon projet-->

        <link rel="preconnect" href="https://fonts.googleapis.com">        
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
        <link rel="stylesheet" href='style.css'>
    </head>

    <!--Le titre-->

    <title>CrochetStar</title>
    <body>
        <header>
            
        <!--Le logo et titre-->
        
        <span>
        <div>
        <a class='bottom' href='index.php' style="margin: 10px;font-size:50px;font-family:Bebas Neue; color:#ffffff"><i>CrochetStar</i>
            <img style="width:120px;height:120px;" href='index.php' src="<?=$root ?>image/pelote.png" alt="Logo" >
        </a>
        </div>
        </span>

        <!--La barre de navigation-->

        <nav class="mt-5 navbar navbar-expand-sm bg-transparent justify-content-center-bottom">
            <ul class='nav-bar'>
            <li class='nav-item'>
                <a class=nav-link href='index.php'><strong>Accueil</strong></a>
            </li>
            <li class='nav-item'>
                <a class=nav-link href='contact.php'><strong>Contact</strong></a>
            </li>
            </ul>
        </nav>
        </header>
    </body>
<HTML>