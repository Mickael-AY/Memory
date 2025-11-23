<?php

namespace App\Controllers;

use Core\BaseController;
use App\Models\Score;

class UserController extends BaseController
{
    public function profile()
    {
        if (!isset($_SESSION['user'])) {
            $this->redirect('/');
        }
        $user = $_SESSION['user'];
        $s = new Score();
        $games = $s->userGames($user['id']);
        $this->render('user/profile', ['user' => $user, 'games' => $games]);
    }
}
