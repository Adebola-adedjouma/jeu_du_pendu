<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jeu du pendu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            color: #243047;
            background: linear-gradient(135deg, #d9f3f0, #e8e4ff);
        }

        .carte {
            width: 100%;
            max-width: 560px;
            padding: 44px 32px;
            text-align: center;
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 18px 50px rgba(40, 51, 91, 0.16);
        }

        .illustration {
            margin-bottom: 12px;
            font-size: 64px;
        }

        h1 {
            margin: 0 0 12px;
            color: #3949ab;
            font-size: clamp(2rem, 7vw, 3rem);
        }

        .description {
            margin: 0 auto 28px;
            max-width: 390px;
            color: #68738a;
            line-height: 1.6;
        }

        .bouton-principal {
            display: inline-block;
            margin-bottom: 28px;
            padding: 14px 26px;
            color: #ffffff;
            font-weight: bold;
            text-decoration: none;
            background: #5b61d6;
            border-radius: 12px;
            box-shadow: 0 8px 18px rgba(91, 97, 214, 0.25);
            transition: background 0.2s, transform 0.2s;
        }

        .bouton-principal:hover {
            background: #454bc0;
            transform: translateY(-2px);
        }

        .liens {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .lien-secondaire {
            padding: 10px 14px;
            color: #4c5590;
            text-decoration: none;
            background: #f1f2ff;
            border-radius: 10px;
            transition: background 0.2s;
        }

        .lien-secondaire:hover {
            background: #e3e5ff;
        }

        @media (max-width: 420px) {
            .carte {
                padding: 34px 20px;
            }

            .liens {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <main class="carte">
        <div class="illustration" aria-hidden="true">🎯</div>

        <h1>Jeu du pendu</h1>

        <p class="description">
            Retrouve le mot caché lettre après lettre.
            Combien de mots peux-tu deviner ?
        </p>

        <a class="bouton-principal" href="connexion.php">
            Se connecter
        </a>

       
    </main>
</body>
</html>