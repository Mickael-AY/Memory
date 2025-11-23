<?php

namespace App\Models;

use Core\Database;
use PDO;

class Score
{
    private PDO $db;
    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function save(int $userId = null, int $pairs, int $moves, int $timeSeconds = null)
    {
        $stmt = $this->db->prepare("INSERT INTO games (user_id, pairs, moves, time_seconds) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $pairs, $moves, $timeSeconds]);
        return $this->db->lastInsertId();
    }

    public function top(int $limit = 10)
    {
        $stmt = $this->db->query("SELECT g.*, u.username FROM games g LEFT JOIN users u ON g.user_id = u.id ORDER BY moves ASC, time_seconds ASC LIMIT $limit");
        return $stmt->fetchAll();
    }

    public function userGames(int $userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM games WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
