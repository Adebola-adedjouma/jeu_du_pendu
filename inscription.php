<?php
require_once("db.php");

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    if($stmt->fetch()){

        $message = "Cet email existe déjà.";

    }else{

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(email, password) VALUES(?, ?)";
        $stmt = $pdo->prepare($sql);

        $resultat = $stmt->execute([$email, $passwordHash]);

        if($resultat){

            header("Location: connexion.php");
            exit();

        }else{

            $message = "Erreur lors de l'inscription.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
</head>
<body>

<h1>Inscription</h1>

<?php
if($message != ""){
    echo "<p>$message</p>";
}
?>

<form method="POST">

    <label>Email :</label>
    <input type="email" name="email" required>

    <br><br>

    <label>Mot de passe :</label>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit">
        S'inscrire
    </button>

</form>

<br>

<a href="connexion.php">Déjà inscrit ? Se connecter</a>

</body>
</html>