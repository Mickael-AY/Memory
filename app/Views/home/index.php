<h1><img src="./assets/img/Kratos-vide.png" width="80" height="80" alt="Kratos">

  MEMORY <img src="./assets/img/Kratos-vide.png" width="80" height="80" alt="Kratos">

</h1>
<div style="text-align: center; margin-bottom: 20px; font-family: 'Cinzel', serif; color: #c9a961; font-size: 1.3em; text-shadow: 0 0 10px rgba(201, 169, 97, 0.5);">
  <p style="background: none; border: none; padding: 10px;">ROYAUME DE MIDGARD</p>
</div>

<div style="text-align: center; margin-bottom: 30px;">
  <a href="/preview" style="color: #8b6f47; text-decoration: none; font-family: 'Cinzel', serif; transition: all 0.3s ease; font-size: 1em;">
    👁️ Voir toutes les cartes disponibles
  </a>
</div>

<form action="/start" method="post">
  <label>
    Nom du Guerrier
    <input type="text" name="username" placeholder="Entrez votre nom..." required>
  </label>

  <label>
    Niveau de Difficulté
    <select name="pairs">
      <?php for ($i = 3; $i <= 12; $i++): ?>
        <option value="<?= $i ?>" <?= $i == 6 ? 'selected' : '' ?>>
          <?= $i ?> paires <?= $i <= 4 ? '(⚡ Facile)' : ($i <= 8 ? '(⚔️ Normal)' : '(🔥 Difficile)') ?>
        </option>
      <?php endfor; ?>
    </select>
  </label>

  <button type="submit">⚡ Commencer la Quête ⚡</button>
</form>