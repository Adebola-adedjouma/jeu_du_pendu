<?php

require_once 'db.php';

/* Vérification de la connexion */
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit;
}

/* Récupération du classement */
$sql = "
SELECT
    users.email,
    SUM(games.points) AS total_points,
    COUNT(games.id) AS nb_parties
FROM users
LEFT JOIN games ON users.id = games.user_id
GROUP BY users.id
ORDER BY total_points DESC
";

$classement = $pdo->query($sql)->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Classement</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Classement des joueurs</h1>

<p>
    Connecté : <?php echo $_SESSION['email']; ?>
</p>

<table border="1">

    <tr>
        <th>Rang</th>
        <th>Joueur</th>
        <th>Points</th>
        <th>Parties jouées</th>
    </tr>

    <?php

    $rang = 1;

    foreach ($classement as $joueur) {

        echo "<tr>";

        echo "<td>" . $rang . "</td>";

        echo "<td>" . htmlspecialchars($joueur['email']) . "</td>";

        echo "<td>" . $joueur['total_points'] . "</td>";

        echo "<td>" . $joueur['nb_parties'] . "</td>";

        echo "</tr>";

        $rang = $rang + 1;
    }

    ?>

</table>

<br>

<a href="accueil.php">Retour à l'accueil</a>

</body>
</html>
