<?php

namespace App\Controllers;

use Core\BaseController;
use App\Models\Score;

class ScoreController extends BaseController
{
    public function index()
    {
        $scoreModel = new Score();
        $top = $scoreModel->top(10);
        $this->render('score/leaderboard', ['top' => $top]);
    }
}
