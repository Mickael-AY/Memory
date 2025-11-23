<?php

/**
 * Layout principal - Thème God of War
 */
?>
<!doctype html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? htmlspecialchars($title, ENT_QUOTES, 'UTF-8') : 'Memory - God of War Edition' ?></title>
  <link rel="stylesheet" href="/assets/godofwar.css">
</head>

<body>
  <header>
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
      <div>
        <a href="/">⚔️ Memory</a>
        <span style="color: #8b6f47;">|</span>
        <a href="/preview">👁️ Cartes</a>
        <span style="color: #8b6f47;">|</span>
        <a href="/leaderboard">🏆 Classement</a>
      </div>
      <?php if (isset($_SESSION['user'])): ?>
        <div>
          <a href="/profile">🛡️ <?= htmlspecialchars($_SESSION['user']['username']) ?></a>
        </div>
      <?php endif; ?>
    </div>
  </header>

  <main>
    <?= $content ?>
  </main>

  <footer class="game-footer">
    <p>
      ⚔️ Memory Game - God of War Edition |
      <a href="https://github.com/Mickael-AY/Memory" target="_blank" rel="noopener noreferrer">
        📦 Repository GitHub
      </a>
    </p>
  </footer>

  <script src="/assets/js/game.js"></script>
</body>

</html>