<?php
require_once("db.php");

if(!isset($_SESSION["mot"])){
    echo "Aucune partie en cours.";
    exit();
}

$mot = strtoupper($_SESSION["mot"]);

if(!isset($_SESSION["vies"])){
    $_SESSION["vies"] = 8;
}

if(!isset($_SESSION["lettres"])){
    $_SESSION["lettres"] = array();
}

$message = "";

if(isset($_POST["lettre"])){

    $lettre = strtoupper($_POST["lettre"]);

    $_SESSION["lettres"][] = $lettre;

    if(strpos($mot, $lettre) !== false){
        $message = "Bonne lettre !";
    }
    else{
        $_SESSION["vies"]--;
        $message = "Mauvaise lettre !";
    }
}

$mot_affiche = "";

for($i = 0; $i < strlen($mot); $i++){

    $lettre_mot = $mot[$i];

    if(in_array($lettre_mot, $_SESSION["lettres"])){
        $mot_affiche .= $lettre_mot . " ";
    }
    else{
        $mot_affiche .= "_ ";
    }
}

if(str_replace(" ", "", $mot_affiche) == $mot){

    if($_SESSION["difficulty"] == "easy"){
        $points = 10;
    }
    elseif($_SESSION["difficulty"] == "medium"){
        $points = 20;
    }
    else{
        $points = 30;
    }

    if($_SESSION["sauvegarde"] == false){

        $user_id = $_SESSION["user_id"];

        $sql = "INSERT INTO games (user_id, difficulty, points, victory)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $user_id,
            $_SESSION["difficulty"],
            $points,
            1
        ]);

        $_SESSION["sauvegarde"] = true;
    }

    $message = "Vous avez gagné ! +" . $points . " points";
}

if($_SESSION["vies"] <= 0){

    if($_SESSION["sauvegarde"] == false){

        $user_id = $_SESSION["user_id"];

        $sql = "INSERT INTO games (user_id, difficulty, points, victory)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $user_id,
            $_SESSION["difficulty"],
            0,
            0
        ]);

        $_SESSION["sauvegarde"] = true;
    }

    $message = "Vous avez perdu ! Le mot était : " . $mot;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Jeu du pendu</title>
</head>
<body>

<h1>Jeu du pendu</h1>

<p><strong>Mot :</strong> <?php echo $mot_affiche; ?></p>

<p><strong>Vies restantes :</strong> <?php echo $_SESSION["vies"]; ?></p>

<p><strong>Lettres proposées :</strong>
<?php echo implode(", ", $_SESSION["lettres"]); ?>
</p>

<p><?php echo $message; ?></p>

<?php if($_SESSION["vies"] > 0 && str_replace(" ", "", $mot_affiche) != $mot){ ?>

<form method="POST">

    <label>Choisissez une lettre :</label>

    <input
        type="text"
        name="lettre"
        maxlength="1"
        required
    >

    <button type="submit">
        Valider
    </button>

</form>

<?php } ?>

<br>

<a href="accueil.php">Retour au menu</a>

</body>
</html>
