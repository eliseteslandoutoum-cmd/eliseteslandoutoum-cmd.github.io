    <!--j'utilise include pour inclure mon header sans le refaire et require pour les fonctions du formulaire sans les refaire-->

<?php
    include_once('include/header.inc.php');
    require_once('include/fonction.php');
?>

    <!--j'utilise la class blur sur le body pour rendre le background flou-->

    <body class="blur"> 

    <section style="padding:10px;">
        <!--côté gauche-->
    <article id="art1">
    <?php
    var_dump($_POST);
    if (isset($_POST['nom']))
    { 
        echo 'ligne 18';
      $nom=htmlspecialchars($_POST['nom']);
      $prenom=htmlspecialchars($_POST['prenom']);
      $compte=htmlspecialchars($_POST['compte']);
      if (empty($nom)||empty($prenom)||empty($compte))
      {
    ?>
        <div class="alert alert-info text-center" role="alert">
        Ajout echoué...
        <a class="alert-link">Veuillez saisir le nom/prénom/courriel</a>
        </div>
    <?php 
      }
      else
      {
        if(spechar($nom)||spechar($prenom)||spechar($compte))
            {
            //debugage afin de tester la connection à la bd avec un select simple
            echo "if($nom)";
            $ch="SELECT * FROM contact ;";       
            $conbd=getPdo();
            $req=$conbd->query($ch);
            $res=$req->fetch();
            var_dump($res);
            ajoutContact($nom,$prenom,$compte);
            
          ?>
          <div class="alert alert-info text-center" role="alert">
           courriel enregistré
      </div>
    <?php 
      }else
      { ?>
      <div class="alert alert-info text-center" role="alert">
         
        <a class="alert-link">caractère invalide</a>...
      </div>

      <?php 
      } 
      } 
    }?>
        <form action='contact.php' method='post'>
            <label style="font-family:Bebas Neue;
                          font-size:20px;" for="form">Nom</label>
            <input id="nomform" name="nom" minlength="1" maxlength="30" type="text"></input>
            <br><br>

            <label style="font-family:Bebas Neue;
                          font-size:20px;" for="form">Prénom</label>
            <input id="prenomform" name="prenom" minlength="1" maxlength="30" type="text"></input>
            <br><br>

            <label style="font-family:Bebas Neue;
                          font-size:20px;" for="form">Compte</label>
            <input id="compteform" name="compte" minlength="1" maxlength="99"type="text"></input>
            <br><br>

            <h5 style="font-family:Bebas Neue;
                          font-size:20px;" class="titre">Commentaire</h5>
            <label for="form"></label>
            <textarea name='commentaire' type="text" style="height:200px;width:500px;" ></textarea>
            <br><br>

            <input type='submit' style="background-color: #740696;" class="mt-4 btn btn-secondary">Envoyer</button>
        </form>
    </article>

    <!--côté droit-->

    <article>
        <a style="justify-content:center center;display:center;"href='https://www.instagram.com/the_crochetstar/'>
        <div class="div_about">
            <img style="margin:0px;height:50px;width:50px" src="icon/Insta_icon.png" alt="Instagram">
            <!---<p><strong>Instagram</strong></p>-->
        </div> 
        </a>
        <h4 style="font-family:Bebas Neue;
                          font-size:30px;
                          color: #1e1e1ef5;">Instagram</h4>
    </article>
    </section>

    </body>
    <!--include pour inclure le footer sans le refaire-->
    <?php include 'include/footer.inc.php' ?>
<HTML>