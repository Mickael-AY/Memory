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
            'kratos' => 'Kratos',
            'axe' => 'Hache Leviathan',
            'blades' => 'Lames du Chaos',
            'atreus' => 'Atreus',
            'midgard' => 'Midgard',
            'yggdrasil' => 'Yggdrasil',
            'thor' => 'Mjolnir',
            'odin' => 'Odin',
            'valkyrie' => 'Valkyrie',
            'draugr' => 'Draugr',
            'jormungandr' => 'Jörmungandr',
            'fenrir' => 'Fenrir',
            'rune' => 'Rune',
            'asgard' => 'Asgard',
            'mimir' => 'Mimir',
            'freya' => 'Freya'
        ];
        $this->render('home/preview', compact('cards'));
    }
}
