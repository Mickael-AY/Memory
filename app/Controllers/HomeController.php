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
            'lame du chaos' => 'Lame du Chaos',
            'axe' => 'Baldur',
            'blades' => 'God of War',
            'atreus' => 'père & fils',
            'hache' => 'Hache Leviathan',
            'PortraitMimir' => 'Mimir',
            'thor' => 'Kratos',
            'odin' => 'Jörmungandr',
            'Creating-the-Valkyries' => 'Valkyrie',
            'draugr' => 'Angrboda',
            'jormungandr' => 'Atreus',
            'fenrir-1' => 'Fenrir',
            'rune' => 'Racknarök',
            'Odin-' => 'Odin',
            'mimir' => 'Thor',
            'freya-1' => 'Freya'
        ];
        $this->render('home/preview', compact('cards'));
    }
}
