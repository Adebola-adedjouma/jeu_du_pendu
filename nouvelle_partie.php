<?php
require_once("db.php");

if(isset($_POST["difficulty"])){

    $difficulty = $_POST["difficulty"];

    $sql = "SELECT * FROM words WHERE difficulty = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$difficulty]);

    $mots = $stmt->fetchAll();

    $mot = $mots[rand(0, count($mots) - 1)];

    $_SESSION["mot"] = strtoupper($mot["word"]);
    $_SESSION["vies"] = 8;

    $mot_maj = $_SESSION["mot"];

    $_SESSION["lettres"] = array();

    $position = rand(0, strlen($mot_maj) - 1);

    $_SESSION["lettres"][] = $mot_maj[$position];
    $_SESSION["difficulty"] = $difficulty;
    $_SESSION["sauvegarde"] = false;
    header("Location: jeu.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle partie</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Nouvelle partie</h1>

<form method="POST">

    <label>Choisissez une difficulté :</label>

    <br><br>

    <select name="difficulty">
        <option value="easy">Facile</option>
        <option value="medium">Moyen</option>
        <option value="hard">Difficile</option>
    </select>

    <br><br>

    <button type="submit">
        Commencer
    </button>

</form>

<br>

<a href="accueil.php">Retour au menu</a>

</body>
</html>
