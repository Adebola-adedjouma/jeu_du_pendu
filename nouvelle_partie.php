<?php
// 1. Inclusion de la base de données et des fonctions utilitaires
require_once "db.php";               // Démarre la session et définit $pdo[cite: 10]
require_once "includes/functions.php"; // Fonctions e(), redirect(), exiger_connexion(), etc.[cite: 11]

// 2. Sécurisation : l'utilisateur doit être connecté[cite: 3, 11]
exiger_connexion();

$erreur = "";

// 3. Traitement de la création de la partie lors de la soumission du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["difficulty"])) {
    $difficulty = $_POST["difficulty"];
    $niveaux_valides = ['easy', 'medium', 'hard'];

    if (!in_array($difficulty, $niveaux_valides, true)) {
        $erreur = "Niveau de difficulté invalide.";
    } else {
        // A. Sélection aléatoire d'un mot correspondant à la difficulté choisie[cite: 4]
        $stmtWord = $pdo->prepare("SELECT * FROM words WHERE difficulty = ? ORDER BY RAND() LIMIT 1");
        $stmtWord->execute([$difficulty]);
        $wordData = $stmtWord->fetch();

        if (!$wordData) {
            $erreur = "Aucun mot disponible pour cette difficulté.";
        } else {
            $userId = $_SESSION["user_id"];
            $wordId = $wordData["id"];
            $mot = mb_strtoupper($wordData["word"], 'UTF-8');

            // B. Insertion de la nouvelle partie dans la table `games`[cite: 1]
            $stmtGame = $pdo->prepare("
                INSERT INTO games (user_id, word_id, difficulty, attempts, lives_left, victory, points, started_at) 
                VALUES (?, ?, ?, 0, 8, NULL, 0, NOW())
            ");
            $stmtGame->execute([$userId, $wordId, $difficulty]);
            $gameId = $pdo->lastInsertId();

            // C. Détermination du nombre de lettres à révéler selon la difficulté[cite: 4]
            $nbLettresAReveler = 0;
            if ($difficulty === 'easy') {
                $nbLettresAReveler = 2;
            } elseif ($difficulty === 'medium') {
                $nbLettresAReveler = 1;
            }

            if ($nbLettresAReveler > 0) {
                // Découpage du mot en lettres uniques
                $lettresUniques = array_unique(mb_strsplit($mot));
                
                // Mélange aléatoire pour tirer les lettres[cite: 4]
                shuffle($lettresUniques);
                
                // Extraire le nombre de lettres nécessaires[cite: 4]
                $lettresTirees = array_slice($lettresUniques, 0, $nbLettresAReveler);

                // Insertion des lettres révélées dans `guessed_letters`[cite: 1, 4]
                $stmtLetter = $pdo->prepare("
                    INSERT INTO guessed_letters (game_id, letter, is_correct, guessed_at) 
                    VALUES (?, ?, 1, NOW())
                ");

                foreach ($lettresTirees as $lettre) {
                    $stmtLetter->execute([$gameId, $lettre]);
                }
            }

            // D. Redirection vers la page du jeu avec l'identifiant de la partie[cite: 3, 11]
            redirect("jeu.php?id=" . $gameId);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Partie - Jeu du Pendu</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h1>Lancer une Nouvelle Partie</h1>
    <p>Choisissez votre niveau de difficulté pour commencer :</p>

    <?php if (!empty($erreur)): ?>
        <p class="erreur"><?= e($erreur); ?></p>
    <?php endif; ?>

    <form method="POST" action="nouvelle_partie.php">
        <div class="difficulty-options">
            <label class="card-option">
                <input type="radio" name="difficulty" value="easy" checked>
                <div class="card-content">
                    <h3>Facile</h3>
                    <p>Mots courts, <strong>2 lettres</strong> révélées dès le début.</p>
                </div>
            </label>

            <label class="card-option">
                <input type="radio" name="difficulty" value="medium">
                <div class="card-content">
                    <h3>Moyen</h3>
                    <p>Mots de taille moyenne, <strong>1 lettre</strong> révélée.</p>
                </div>
            </label>

            <label class="card-option">
                <input type="radio" name="difficulty" value="hard">
                <div class="card-content">
                    <h3>Difficile</h3>
                    <p>Mots complexes, <strong>aucune lettre</strong> révélée.</p>
                </div>
            </label>
        </div>

        <button type="submit" class="btn-submit">Commencer la partie</button>
    </form>

    <p><a href="index.php">Retour au menu principal</a></p>
</div>

</body>
</html> 