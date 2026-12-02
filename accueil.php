<?php
require_once("db.php");

if(!isset($_SESSION["user_id"])){
    header("Location: connexion.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
</head>
<body>

    <h1>Bienvenue dans le jeu du pendu</h1>

    <br>

    <a href="nouvelle_partie.php">
        <button>Nouvelle partie</button>
    </a>

    <br><br>

    <a href="classement.php">
        <button>Classement</button>
    </a>

    <br><br>

    <a href="historique.php">
        <button>Historique</button>
    </a>

    <br><br>

    <a href="deconnexion.php">
        <button>Déconnexion</button>
    </a>

</body>
</html>