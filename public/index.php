<?php
// Démarrage de la session pour gérer les utilisateurs et les parties en cours
session_start();

// Chargement de l'autoloader de Composer
require_once __DIR__ . "/../vendor/autoload.php";

// Chargement des variables d'environnement (.env)
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/../");
$dotenv->safeLoad();

// Importation des classes
use Core\Router;

// Initialisation du routeur
$router = new Router();

// ============================================
// DÉFINITION DES ROUTES
// ============================================

// Page d'accueil
$router->get('/', 'App\\Controllers\\HomeController@index');

// Preview des cartes
$router->get('/preview', 'App\\Controllers\\HomeController@preview');

// Routes du jeu
$router->post('/start', 'App\\Controllers\\GameController@start');
$router->get('/play', 'App\\Controllers\\GameController@play');
$router->post('/finish', 'App\\Controllers\\GameController@finish');

// Classement (Top 10)
$router->get('/leaderboard', 'App\\Controllers\\ScoreController@index');

// Profil utilisateur
$router->get('/profile', 'App\\Controllers\\UserController@profile');

// Exécution du routeur
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
