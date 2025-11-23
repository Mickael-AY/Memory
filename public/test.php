<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Test de routage - Memory</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }

        h1 {
            color: #333;
        }

        .test-section {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .test-link {
            display: block;
            padding: 15px;
            margin: 10px 0;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
            transition: background 0.3s;
        }

        .test-link:hover {
            background: #45a049;
        }

        .warning {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }

        .success {
            background: #d4edda;
            border: 1px solid #28a745;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>

<body>
    <h1>🧪 Page de test - Memory Game</h1>

    <div class="success">
        ✅ Si vous voyez cette page, le serveur fonctionne correctement !
    </div>

    <div class="test-section">
        <h2>📋 Routes disponibles</h2>
        <p>Cliquez sur chaque lien pour tester :</p>

        <a href="/" class="test-link">🏠 Page d'accueil (/)</a>
        <a href="/preview" class="test-link">👁️ Preview des cartes (/preview)</a>
        <a href="/leaderboard" class="test-link">🏆 Classement (/leaderboard)</a>
        <a href="/play" class="test-link">🎮 Jeu en cours (/play) - doit rediriger</a>
    </div>

    <div class="test-section">
        <h2>⚠️ Comportements attendus</h2>

        <div class="warning">
            <strong>🎮 /play</strong><br>
            Si vous cliquez sans avoir démarré de partie, vous devez être redirigé vers la page d'accueil.
            C'est normal et correct !
        </div>

        <div class="warning">
            <strong>👤 /profile</strong><br>
            Accessible uniquement après avoir joué au moins une partie.
        </div>
    </div>

    <div class="test-section">
        <h2>🎯 Test complet recommandé</h2>
        <ol>
            <li>Allez sur <strong>Page d'accueil</strong></li>
            <li>Entrez votre nom et choisissez la difficulté</li>
            <li>Cliquez sur "Commencer la Quête"</li>
            <li>Jouez au memory (trouvez les paires)</li>
            <li>Vérifiez que votre score apparaît dans le classement</li>
            <li>Consultez votre profil</li>
            <li>Regardez la page preview des cartes</li>
        </ol>
    </div>

    <div class="test-section">
        <h2>🔧 Configuration serveur</h2>
        <p><strong>PHP Version:</strong> <?= phpversion() ?></p>
        <p><strong>URL actuelle:</strong> <?= $_SERVER['REQUEST_URI'] ?? 'N/A' ?></p>
        <p><strong>Méthode:</strong> <?= $_SERVER['REQUEST_METHOD'] ?? 'N/A' ?></p>

        <?php if (session_status() === PHP_SESSION_ACTIVE): ?>
            <p style="color: green;">✅ Session active</p>
        <?php else: ?>
            <p style="color: orange;">⚠️ Session non active</p>
        <?php endif; ?>
    </div>

    <div class="test-section">
        <h2>📁 Fichiers importants</h2>
        <p>Vérification des fichiers clés :</p>
        <?php
        $files = [
            '../app/Controllers/HomeController.php',
            '../app/Controllers/GameController.php',
            '../app/Views/home/preview.php',
            '../app/Views/game/play.php',
            '../public/assets/global.css',
            '../public/assets/img/kratos.png'
        ];

        foreach ($files as $file) {
            $exists = file_exists(__DIR__ . '/' . $file);
            $icon = $exists ? '✅' : '❌';
            $color = $exists ? 'green' : 'red';
            echo "<p style='color: $color;'>$icon " . basename($file) . "</p>";
        }
        ?>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <a href="/" style="display: inline-block; padding: 15px 30px; background: #8b4513; color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">
            ⚔️ Retour au jeu
        </a>
    </div>
</body>

</html>