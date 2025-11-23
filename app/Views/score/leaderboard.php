<h2>🏆 HALL DES LÉGENDES 🏆</h2>

<div style="text-align: center; margin-bottom: 20px; color: #c9a961; font-family: 'Cinzel', serif;">
  <p style="background: none; border: none; font-size: 1.2em;">Les plus grands guerriers de Midgard</p>
</div>

<table>
  <thead>
    <tr>
      <th>🏅 Rang</th>
      <th>⚔️ Guerrier</th>
      <th>🎯 Paires</th>
      <th>💥 Coups</th>
      <th>⏱️ Temps</th>
      <th>📅 Date</th>
    </tr>
  </thead>
  <tbody>
    <?php 
    $i=1; 
    $medals = ['🥇', '🥈', '🥉'];
    foreach($top as $row): 
      $medal = isset($medals[$i-1]) ? $medals[$i-1] : '';
    ?>
      <tr style="<?=$i<=3?'font-weight: bold; color: #c9a961;':''?>">
        <td><?=$medal?> <?=$i++?></td>
        <td><?=htmlspecialchars($row['username'] ?: 'Anonyme')?></td>
        <td><?=$row['pairs']?></td>
        <td><?=$row['moves']?></td>
        <td><?=$row['time_seconds']?>s</td>
        <td><?=date('d/m/Y', strtotime($row['created_at']))?></td>
      </tr>
    <?php endforeach; ?>
    <?php if(empty($top)): ?>
      <tr>
        <td colspan="6" style="text-align: center; padding: 40px; color: #8b6f47; font-style: italic;">
          Aucune quête n'a encore été accomplie. Soyez le premier guerrier !
        </td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

<div style="text-align: center; margin-top: 30px;">
  <a href="/" style="display: inline-block; background: linear-gradient(135deg, #8b4513 0%, #5c2e0f 100%); color: #fff; padding: 15px 30px; border-radius: 10px; text-decoration: none; font-family: 'Cinzel', serif; font-weight: 600; border: 2px solid #c9a961; transition: all 0.3s ease;">
    ⚡ Commencer une Quête
  </a>
</div>
