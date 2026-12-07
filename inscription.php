<?php
require_once("db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    if ($stmt->fetch()) {

        $message = "Cet email existe déjà.";

    } else {

        if (strlen($password) < 8) {

            $message = "Le mot de passe doit contenir au moins 8 caractères.";

        } elseif (!preg_match('/[A-Z]/', $password)) {

            $message = "Le mot de passe doit contenir au moins une majuscule.";

        } elseif (!preg_match('/[^a-zA-Z0-9]/', $password)) {

            $message = "Le mot de passe doit contenir au moins un caractère spécial.";

        } else {

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users(email, password) VALUES(?, ?)";
            $stmt = $pdo->prepare($sql);

            if ($stmt->execute([$email, $passwordHash])) {

                header("Location: connexion.php");
                exit();

            } else {

                $message = "Erreur lors de l'inscription.";

            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Inscription</h1>

<?php
if (!empty($message)) {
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

    <small>
        Au moins 8 caractères, une majuscule et un caractère spécial.
    </small>

    <br><br>

    <button type="submit">S'inscrire</button>

</form>

<br>

<a href="connexion.php">Déjà inscrit ? Se connecter</a>

</body>
</html>
