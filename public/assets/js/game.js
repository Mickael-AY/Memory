/**
 * Memory Game - God of War Edition
 * JavaScript pour la logique du jeu
 */

document.addEventListener('DOMContentLoaded', function() {
    const grid = document.getElementById('grid');
    if (!grid) return; // Si on n'est pas sur la page de jeu, on sort

    let first = null;
    let second = null;
    let moves = parseInt(document.getElementById('moves').textContent || '0');
    let matched = 0;
    const pairs = parseInt(grid.dataset.pairs, 10);
    let time = 0;
    
    // Démarrage du chronomètre
    let timerInterval = setInterval(() => {
        time++;
        document.getElementById('time').textContent = time;
    }, 1000);

    /**
     * Met à jour le compteur de coups
     */
    function updateMoves() {
        moves++;
        document.getElementById('moves').textContent = moves;
    }

    /**
     * Vérifie si la partie est terminée
     */
    function checkFinish() {
        if (matched === pairs) {
            clearInterval(timerInterval);
            
            // Remplir le formulaire caché
            document.getElementById('hiddenMoves').value = moves;
            document.getElementById('hiddenTime').value = time;
            
            // Petit délai avant soumission pour montrer la dernière paire
            setTimeout(() => {
                document.getElementById('finishForm').submit();
            }, 800);
        }
    }

    /**
     * Gestion des clics sur les cartes
     */
    grid.addEventListener('click', function(e) {
        const card = e.target.closest('.card');
        
        // Vérifications
        if (!card) return;
        if (card.classList.contains('matched')) return;
        if (card.classList.contains('revealed')) return;
        if (second !== null) return; // On attend que les 2 cartes se retournent

        // Révéler la carte
        card.classList.add('revealed');

        // Première carte sélectionnée
        if (!first) {
            first = card;
            return;
        }

        // Empêcher de cliquer deux fois sur la même carte
        if (first === card) return;

        // Deuxième carte sélectionnée
        second = card;
        updateMoves();

        // Vérifier si les cartes correspondent
        const v1 = first.dataset.value;
        const v2 = second.dataset.value;

        if (v1 === v2) {
            // Paire trouvée !
            first.classList.add('matched');
            second.classList.add('matched');
            first = null;
            second = null;
            matched++;
            checkFinish();
        } else {
            // Pas de correspondance, cacher après 700ms
            setTimeout(() => {
                first.classList.remove('revealed');
                second.classList.remove('revealed');
                first = null;
                second = null;
            }, 700);
        }
    });
});
