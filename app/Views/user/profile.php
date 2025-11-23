<h2>⚔️ PROFIL DU GUERRIER ⚔️</h2>

<div style="text-align: center; padding: 30px; background: linear-gradient(135deg, rgba(20, 25, 45, 0.9) 0%, rgba(45, 30, 20, 0.9) 100%); border: 3px solid #8b6f47; border-radius: 15px; max-width: 600px; margin: 30px auto; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.7);">
  <div style="font-size: 3em; margin-bottom: 10px;">🛡️</div>
  <h3 style="color: #c9a961; font-family: 'Cinzel', serif; font-size: 2em; margin: 0;"><?=htmlspecialchars($user['username'])?></h3>
  <p style="background: none; border: none; color: #8b6f47; font-style: italic; margin-top: 10px;">Guerrier de Midgard</p>
</div>

<h3 style="text-align: center; color: #c9a961; font-family: 'Cinzel', serif; margin: 40px 0 20px;">📜 Historique des Quêtes</h3>

<?php if(!empty($games)): ?>
<table>
  <thead>
    <tr>
      <th>📅 Date</th>
      <th>🎯 Paires</th>
      <th>💥 Coups</th>
      <th>⏱️ Temps</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($games as $g): ?>
      <tr>
        <td><?=date('d/m/Y H:i', strtotime($g['created_at']))?></td>
        <td><?=$g['pairs']?></td>
        <td><?=$g['moves']?></td>
        <td><?=$g['time_seconds']?>s</td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php else: ?>
  <p style="text-align: center; padding: 40px; color: #8b6f47; font-style: italic;">
    Aucune quête accomplie pour le moment. Votre légende commence maintenant !
  </p>
<?php endif; ?>

<div style="text-align: center; margin-top: 30px;">
  <a href="/" style="display: inline-block; background: linear-gradient(135deg, #8b4513 0%, #5c2e0f 100%); color: #fff; padding: 15px 30px; border-radius: 10px; text-decoration: none; font-family: 'Cinzel', serif; font-weight: 600; border: 2px solid #c9a961; transition: all 0.3s ease;">
    ⚡ Nouvelle Quête
  </a>
  <a href="/leaderboard" style="display: inline-block; background: linear-gradient(135deg, #1a2540 0%, #2a1810 100%); color: #c9a961; padding: 15px 30px; margin-left: 15px; border-radius: 10px; text-decoration: none; font-family: 'Cinzel', serif; font-weight: 600; border: 2px solid #c9a961; transition: all 0.3s ease;">
    🏆 Classement
  </a>
</div>
