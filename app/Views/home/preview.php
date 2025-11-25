<style>
    .preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 20px;
        padding: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .preview-card {
        text-align: center;
        padding: 20px;
        background: linear-gradient(135deg, rgba(20, 25, 45, 0.9) 0%, rgba(45, 30, 20, 0.9) 100%);
        border: 2px solid #8b6f47;
        border-radius: 10px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .preview-card:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 30px rgba(201, 169, 97, 0.4);
    }

    .preview-card img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        object-position: center center;
        border-radius: 8px;
        filter: drop-shadow(0 0 10px rgba(201, 169, 97, 0.5));
        margin-bottom: 10px;
        display: block;
    }

    .preview-card p {
        color: #c9a961;
        font-family: 'Cinzel', serif;
        margin: 0;
        padding: 5px;
        font-size: 0.9em;
        background: none !important;
        border: none !important;
    }
</style>

<h1>
    <img src="./assets/img/Lame-du-chaos.png" width="150" height="130" alt="Kratos"> CARTES <img src="./assets/img/Hache.png" width="180" height="135" alt="Kratos">

</h1>

<div style="text-align: center; margin-bottom: 30px;">
    <a href="/" style="display: inline-block; background: linear-gradient(135deg, #8b4513 0%, #5c2e0f 100%); color: #fff; padding: 15px 30px; border-radius: 10px; text-decoration: none; font-family: 'Cinzel', serif; font-weight: 600; border: 2px solid #c9a961; margin: 0 10px;">
        🏠 Retour à l'accueil
    </a>
    <a href="/leaderboard" style="display: inline-block; background: linear-gradient(135deg, #1a2540 0%, #2a1810 100%); color: #c9a961; padding: 15px 30px; border-radius: 10px; text-decoration: none; font-family: 'Cinzel', serif; font-weight: 600; border: 2px solid #c9a961; margin: 0 10px;">
        🏆 Classement
    </a>
</div>

<div style="text-align: center; margin-bottom: 30px; padding: 20px; background: rgba(20, 25, 45, 0.5); border-radius: 10px; border: 2px solid #8b6f47; max-width: 800px; margin: 20px auto;">
    <p style="color: #d4c5b9; font-size: 1.1em; background: none !important; border: none !important; padding: 0;">
        Voici les 16 symboles de la mythologie nordique utilisés dans le jeu Memory God of War.<br>
        <em style="color: #8b6f47; font-size: 0.9em;">Cliquez sur "Retour à l'accueil" pour commencer une quête !</em>
    </p>
</div>

<div class="preview-grid">
    <?php foreach ($cards as $key => $name): ?>
        <div class="preview-card">
            <img src="/assets/img/<?= $key ?>.jpg" alt="<?= htmlspecialchars($name) ?>">
            <p><?= htmlspecialchars($name) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<div style="text-align: center; margin-top: 40px; padding: 30px; background: linear-gradient(135deg, rgba(20, 25, 45, 0.9) 0%, rgba(45, 30, 20, 0.9) 100%); border: 3px solid #8b6f47; border-radius: 15px; max-width: 600px; margin: 40px auto;">
    <h3 style="color: #c9a961; font-family: 'Cinzel', serif; margin-bottom: 20px;">⚡ Prêt pour la bataille ? ⚡</h3>
    <a href="/" style="display: inline-block; background: linear-gradient(135deg, #8b4513 0%, #5c2e0f 100%); color: #fff; padding: 15px 40px; border-radius: 10px; text-decoration: none; font-family: 'Cinzel', serif; font-weight: 600; font-size: 1.2em; border: 2px solid #c9a961; transition: all 0.3s ease;">
        🎮 Commencer une quête
    </a>
</div>