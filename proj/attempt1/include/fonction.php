<?php
//--fonction getpdo du tp7 avec Mme Jouin--//
 function getPdo(){
// **************************** TODO : Paramètres de connexion (à renseigner) ---
    $host    = 'localhost';
    $port    = '3307';                 // numéro du port du SGBDR utilisé
    $dbname  = 'crochetform';      		  // nom de la BD sur le SGBDR
    $user    = 'elise_personnel';               // utilisateur créé pour la connexion (ex: user_personnel)
    $pass    = 'Sysadmin2@';               // mot de passe de cet utilisateur
    $charset = 'utf8';

// --- Connexion PDO ---
    try {
        $conbd = new PDO(
            "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // lève des exceptions en cas d'erreur SQL
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // tableaux associatifs par défaut
                PDO::ATTR_EMULATE_PREPARES   => false,                   // requêtes préparées natives (plus sécurisé)
            ]
            );
        return $conbd;    
    } catch (PDOException $e) {
        // EN DÉVELOPPEMENT uniquement — à ne jamais laisser en production
        die('<div class="alert alert-danger m-3">
                <strong>Erreur de connexion</strong><br>
                Vérifiez vos paramètres dans la fonction getPdo de fonctionsBD.inc.php<br>
                <small class="text-muted">' . htmlspecialchars($e->getMessage()) . '</small>
            </div></article></section>');
        // EN PRODUCTION : Ne PAS afficher le message brut ($e->getMessage() peut contenir le mot de passe)
        // décommenter la ligne suivante qui affiche un message neutre et supprimer le bloc // en développement
        // die('<p class="alert alert-danger m-3">Impossible de se connecter à la base de données. Contactez l\'administrateur.</p>');
    }    
}

function ajoutNom($nomC) { 
	$conbd=getPdo(); // $conbd permettra ensuite d'exécuter les requêtes vers la BD
    $ch = 'INSERT INTO contact (nom) VALUE ("'.$nomC.'")';    
    $req = $conbd->query($ch); // $conbd contient un objet Pdo
}

    /**
     * fonction ajoutPrenom
    * ajouter un prénom dans la bd
    */

function ajoutPrenom($prenomC) { 
    echo 'ajoutPrenom';
	$conbd=getPdo(); // $conbd permettra ensuite d'exécuter les requêtes vers la BD
    echo 'pdo'; 
    $ch = 'INSERT INTO contact (prenom) VALUE ("'.$prenomC.'")';    
    $req = $conbd->query($ch); // $conbd contient un objet Pdo
}     
        /**
     * fonction ajoutPrenom
    * ajouter un prénom dans la bd
    */

function ajoutContact($nomC,$prenomC,$compteC) { 
	$conbd=getPdo(); // $conbd permettra ensuite d'exécuter les requêtes vers la BD
    echo 'pdo'; 
    $req = $conbd->prepare('INSERT INTO contact (nom,prenom,compte) VALUES (:nom, :prenom, :compte)');
    $res=$req->execute(array(
    'nom'=> $nomC,
    'prenom'=>$prenomC,
    'compte'=> $compteC    
    ));
}     
    
    /**
    * fonction ajoutcompte
    * ajouter un prénom dans la bd
    */

function ajoutCompte($compteC) { 
	$conbd=getPdo(); // $conbd permettra ensuite d'exécuter les requêtes vers la BD
    $ch = 'INSERT INTO contact (compte) VALUE ("'.$compteC.'")';    
    $req = $conbd->query($ch); // $conbd contient un objet Pdo
}

    /**
    * fonction spechar
    * vérifie s'il y a des caractères spéciaux
    */

function spechar($char){
    return preg_match('/^[a-zA-Z0-9]{0,}$/', $char);
}

?>