<?php

namespace App\Controllers;

use Core\BaseController;

/**
 * Classe HomeController
 * ----------------------
 * Contrôleur responsable de la page d'accueil
 */
class HomeController extends BaseController
{
    /**
     * Page d'accueil - Formulaire de démarrage
     */
    public function index(): void
    {
        $this->render('home/index', [
            'title' => 'Memory - God of War Edition',
        ]);
    }

    /**
     * Page de preview des cartes disponibles
     */
    public function preview(): void
    {
        $cards = [
            'odin2' => 'Odin',
            'blades' => 'God of War',
            'axe' => 'Baldur',
            'blades2' => 'Lame du Chaos',
            'yggdrasil' => 'Yggdrasil',
            'draugr' => 'Angrboda',
            'fenrir' => 'Fenrir',
            'freya' => 'Freya',
            'jormungandr' => 'Atreus',
            'midgard' => 'Colère de Kratos',
            'mimir' => 'Thors',
            'odin' => 'Jörmungandr',
            'rune' => 'Racknarök',
            'thor' => 'Kratos',
            'Creating-the-Valkyries' => 'Valkyrie',
            'axe2' => 'Baldur'
        ];
        $this->render('home/preview', compact('cards'));
    }
}
