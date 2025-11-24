<?php

namespace App\Controllers;

use Core\BaseController;
use App\Models\User;
use App\Models\Card;
use App\Models\Score;

/**
 * Classe GameController
 * ---------------------
 * Contrôleur principal du jeu Memory
 * Gère le démarrage, le déroulement et la fin des parties
 */
class GameController extends BaseController
{
    /**
     * Démarrage d'une nouvelle partie
     * POST : username, pairs (nombre de paires)
     */
    public function start(): void
    {
        // Récupération des données POST
        $username = trim($_POST['username'] ?? '');
        $pairs = (int)($_POST['pairs'] ?? 6);

        // Validation du nombre de paires (minimum 3, maximum 12)
        if ($pairs < 3) $pairs = 3;
        if ($pairs > 12) $pairs = 12;

        // Création ou récupération de l'utilisateur
        $userModel = new User();
        $user = $userModel->findOrCreate($username ?: 'Invité');

        // Génération des cartes
        $available = $this->getAvailableValues();
        shuffle($available);
        $selected = array_slice($available, 0, $pairs);

        // Création des paires de cartes
        $cards = [];
        $id = 1;
        foreach ($selected as $val) {
            $cards[] = (new Card($id++, $val))->toArray();
            $cards[] = (new Card($id++, $val))->toArray();
        }
        shuffle($cards);

        // Sauvegarde en session
        $_SESSION['user'] = $user;
        $_SESSION['cards'] = $cards;
        $_SESSION['pairs'] = $pairs;
        $_SESSION['moves'] = 0;
        $_SESSION['start_time'] = time();

        $this->redirect('/play');
    }

    /**
     * Affichage du plateau de jeu
     */
    public function play(): void
    {
        // Vérifier qu'une partie est en cours
        if (!isset($_SESSION['cards']) || empty($_SESSION['cards'])) {
            $this->redirect('/');
            return;
        }

        // Récupération des données de la partie
        $cards = $_SESSION['cards'] ?? [];
        $pairs = $_SESSION['pairs'] ?? 6;
        $moves = $_SESSION['moves'] ?? 0;

        $this->render('game/play', compact('cards', 'pairs', 'moves'));
    }

    /**
     * Fin de partie et sauvegarde du score
     * POST : moves, time_seconds
     */
    public function finish(): void
    {
        // Vérifier qu'une partie était en cours
        if (!isset($_SESSION['pairs'])) {
            $this->redirect('/');
            return;
        }

        // Récupération des données de score
        $moves = (int)($_POST['moves'] ?? ($_SESSION['moves'] ?? 0));
        $time = (int)($_POST['time_seconds'] ?? (time() - ($_SESSION['start_time'] ?? time())));
        $pairs = $_SESSION['pairs'] ?? 0;
        $userId = $_SESSION['user']['id'] ?? null;

        // Sauvegarde du score
        $score = new Score();
        $score->save($userId, $pairs, $moves, $time);

        // Nettoyage de la session
        unset($_SESSION['cards']);
        unset($_SESSION['pairs']);
        unset($_SESSION['moves']);
        unset($_SESSION['start_time']);

        $this->render('game/result', ['moves' => $moves, 'time' => $time, 'pairs' => $pairs]);
    }

    /**
     * Retourne les valeurs/symboles disponibles pour les cartes
     * Thème God of War / Mythologie Nordique
     */
    private function getAvailableValues(): array
    {
        return [
            'odin2',                     // Odin
            'blades',                    // God of War
            'axe',                       // Baldur
            'blades2',                   // Lame du Chaos
            'yggdrasil',                 // Yggdrasil
            'draugr',                    // Angrboda
            'fenrir',                    // Fenrir
            'freya',                     // Freya
            'jormungandr',               // Atreus
            'midgard',                   // Colère de Kratos
            'mimir',                     // Thors
            'odin',                      // Jörmungandr
            'rune',                      // Racknarök
            'thor',                      // Kratos
            'Creating-the-Valkyries',    // Valkyrie
            'axe3'                       // Baldur
        ];
    }
}
