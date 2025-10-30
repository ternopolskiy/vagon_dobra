<?php
require_once __DIR__ . '/../core/Database.php';

class Follow {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($followerId, $followedId) {
        try {
            error_log("Follow::create - Попытка создать подписку: follower_id={$followerId}, followed_id={$followedId}");
            
            // Используем RETURNING для PostgreSQL
            $sql = "INSERT INTO follows (follower_id, followed_id) VALUES (?, ?) RETURNING id";
            $stmt = $this->db->query($sql, [$followerId, $followedId]);
            
            // Получаем результат
            $result = $stmt->fetch();
            
            if ($result && isset($result['id'])) {
                error_log("Follow::create - Подписка успешно создана с ID: " . $result['id']);
                return true;
            } else {
                error_log("Follow::create - Не удалось получить ID созданной подписки");
                return false;
            }
        } catch (PDOException $e) {
            error_log("Follow::create - Ошибка: " . $e->getMessage());
            // Обработка ошибки дублирования (если подписка уже существует)
            return false;
        }
    }

    public function delete($followerId, $followedId) {
        $sql = "DELETE FROM follows WHERE follower_id = ? AND followed_id = ?";
        return $this->db->execute($sql, [$followerId, $followedId]) > 0;
    }

    public function exists($followerId, $followedId) {
        $sql = "SELECT 1 FROM follows WHERE follower_id = ? AND followed_id = ?";
        return $this->db->fetch($sql, [$followerId, $followedId]) !== false;
    }
}