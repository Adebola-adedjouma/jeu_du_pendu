<?php
require_once("db.php");
$sql = "SELECT total_points
        FROM users
        WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $_SESSION["user_id"]
]);

$joueur = $stmt->fetch();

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

if(isset($_POST["mot_propose"])){

    $mot_propose = strtoupper(trim($_POST["mot_propose"]));

    if($mot_propose == $mot){

        $_SESSION["lettres"] = str_split($mot);

        $message = "Vous avez trouvé le mot !";

    }
    else{

        $_SESSION["vies"] = $_SESSION["vies"] - 3;

        if($_SESSION["vies"] < 0){
            $_SESSION["vies"] = 0;
        }

        $message = "Mauvais mot ! Vous perdez 3 vies.";
    }
}
if(isset($_POST["aide"])){

    if($joueur["total_points"] >= 40){

        $sql = "UPDATE users
                SET total_points = total_points - 20
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $_SESSION["user_id"]
        ]);

        for($i = 0; $i < strlen($mot); $i++){

            if(!in_array(
                $mot[$i],
                $_SESSION["lettres"]
            )){

                $_SESSION["lettres"][] =
                $mot[$i];

                break;
            }
        }

        $message =
        "Une lettre a été révélée (-20 points)";
    }

    else{

        $message =
        "Vous avez besoin de 40 points minimum.";

    }
}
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
        $sql = "UPDATE users
        SET total_points = total_points + ?
        WHERE id = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $points,
    $_SESSION["user_id"]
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
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/jeu.css">
</head>
<body>

<h1>Jeu du pendu</h1>
<p>
    <strong>🏆 Points disponibles :</strong>
    <?php echo $joueur["total_points"]; ?>
</p>

<p><strong>Mot :</strong> <?php echo $mot_affiche; ?></p>

<?php
$erreurs = 8 - $_SESSION["vies"];
?>

<div class="pendu">
    <img src="images/pendu<?php echo $erreurs; ?>.png" alt="Pendu">
</div>

<div class="vies">

<?php

for($i = 1; $i <= 8; $i++){

    if($i <= $_SESSION["vies"]){
        echo "<span class='coeur'>❤️</span>";
    }
    else{
        echo "<span class='coeur-perdu'>🖤</span>";
    }

}

?>

</div>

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
<br>

<h3>Tenter le mot complet</h3>

<form method="POST">

    <input
        type="text"
        name="mot_propose"
        required
    >

    <button type="submit">
        Valider le mot
    </button>

</form>
<form method="POST">

    <button
        type="submit"
        name="aide"
    >
        Révéler une lettre (-20 points)
    </button>

</form>

<?php } ?>

<br>

<a href="accueil.php">Retour au menu</a>

</body>
</html>
