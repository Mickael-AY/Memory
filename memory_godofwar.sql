-- Script SQL pour le jeu Memory - God of War Edition
-- Base de données: memory

CREATE DATABASE IF NOT EXISTS memory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE memory;

-- Table des utilisateurs/joueurs
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des parties/scores
CREATE TABLE IF NOT EXISTS games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    pairs INT NOT NULL COMMENT 'Nombre de paires dans la partie',
    moves INT NOT NULL COMMENT 'Nombre de coups effectués',
    time_seconds INT DEFAULT NULL COMMENT 'Temps en secondes',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_games (user_id),
    INDEX idx_leaderboard (moves ASC, time_seconds ASC),
    INDEX idx_created (created_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion de données de test (optionnel)
INSERT INTO users (username) VALUES 
    ('Kratos'),
    ('Atreus'),
    ('Freya')
ON DUPLICATE KEY UPDATE username=username;

-- Scores de test
INSERT INTO games (user_id, pairs, moves, time_seconds) VALUES
    (1, 6, 12, 45),
    (2, 6, 15, 52),
    (1, 8, 20, 78),
    (3, 6, 14, 48)
ON DUPLICATE KEY UPDATE pairs=pairs;
