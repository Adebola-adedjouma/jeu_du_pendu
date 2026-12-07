<?php
require_once("db.php");

if(!isset($_SESSION["user_id"])){
    echo "Veuillez vous connecter.";
    exit();
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT * FROM games WHERE user_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);

$parties = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Historique des parties</h1>

<?php

if(count($parties) == 0){

    echo "<p>Aucune partie trouvée.</p>";

}else{

    foreach($parties as $partie){

        echo "<p>Date : " . $partie["started_at"] . "</p>";

        echo "<p>Difficulté : " . $partie["difficulty"] . "</p>";

        echo "<p>Points : " . $partie["points"] . "</p>";

        if($partie["victory"] == 1){
            echo "<p>Résultat : Victoire</p>";
        }else{
            echo "<p>Résultat : Défaite</p>";
        }

        echo "<hr>";
    }
}
?>

<a href="accueil.php">Retour au menu</a>

</body>
</html>
