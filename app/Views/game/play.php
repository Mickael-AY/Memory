<h2> <img src="./assets/img/Lame-du-chaos.png" width="100" height="100" alt="Kratos"> QUÊTE EN COURS <img src="./assets/img/Hache.png" width="140" height="115" alt="Kratos"></h2>

<div id="game-info">
  <span style="margin-right: 30px;">⚔️ Coups: <span id="moves"><?= $moves ?></span></span>
  <span>⏱️ Temps: <span id="time">0</span>s</span>
  <span style="margin-left: 30px;">🎯 Paires: <?= $pairs ?></span>
</div>

<div id="grid" data-pairs="<?= $pairs ?>">
  <?php foreach ($cards as $c): ?>
    <div class="card" data-id="<?= $c['id'] ?>" data-value="<?= htmlspecialchars($c['value']) ?>">
      <div class="front">ᚱ</div>
      <div class="back"><img src="/assets/img/<?= htmlspecialchars($c['value']) ?>.jpg" alt="<?= htmlspecialchars($c['value']) ?>"></div>
    </div>
  <?php endforeach; ?>
</div>

<form id="finishForm" action="/finish" method="post" style="display:none;">
  <input type="hidden" name="moves" id="hiddenMoves">
  <input type="hidden" name="time_seconds" id="hiddenTime">
  <button type="submit">✅ Terminer la Quête</button>
</form>