<h2>🏆 QUÊTE TERMINÉE 🏆</h2>

<div style="text-align: center; padding: 40px; background: linear-gradient(135deg, rgba(20, 25, 45, 0.9) 0%, rgba(45, 30, 20, 0.9) 100%); border: 3px solid #8b6f47; border-radius: 15px; max-width: 600px; margin: 30px auto; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.7);">
  <p style="font-size: 1.5em; color: #c9a961; font-family: 'Cinzel', serif; background: none; border: none; margin-bottom: 20px;">
    ⚔️ Statistiques de la Bataille ⚔️
  </p>
  
  <div style="background: rgba(10, 15, 30, 0.6); padding: 30px; border-radius: 10px; border: 2px solid #c9a961; margin: 20px 0;">
    <p style="font-size: 1.3em; margin: 15px 0; background: none; border: none; padding: 10px;">
      <strong style="color: #c9a961;">Nombre de coups:</strong> <span style="color: #fff; font-size: 1.2em;"><?= $moves ?></span>
    </p>
    <p style="font-size: 1.3em; margin: 15px 0; background: none; border: none; padding: 10px;">
      <strong style="color: #c9a961;">Temps écoulé:</strong> <span style="color: #fff; font-size: 1.2em;"><?= $time ?>s</span>
    </p>
    <p style="font-size: 1.3em; margin: 15px 0; background: none; border: none; padding: 10px;">
      <strong style="color: #c9a961;">Difficulté:</strong> <span style="color: #fff; font-size: 1.2em;"><?= $pairs ?> paires</span>
    </p>
  </div>
  
  <div style="margin-top: 30px;">
    <a href="/" style="display: inline-block; background: linear-gradient(135deg, #8b4513 0%, #5c2e0f 100%); color: #fff; padding: 15px 30px; margin: 10px; border-radius: 10px; text-decoration: none; font-family: 'Cinzel', serif; font-weight: 600; border: 2px solid #c9a961; transition: all 0.3s ease;">
      ⚡ Nouvelle Quête
    </a>
    <a href="/leaderboard" style="display: inline-block; background: linear-gradient(135deg, #1a2540 0%, #2a1810 100%); color: #c9a961; padding: 15px 30px; margin: 10px; border-radius: 10px; text-decoration: none; font-family: 'Cinzel', serif; font-weight: 600; border: 2px solid #c9a961; transition: all 0.3s ease;">
      🏆 Voir le Classement
    </a>
  </div>
</div>
