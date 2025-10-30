<?php
require_once __DIR__ . '/../core/Database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        return $this->db->fetchAll("SELECT * FROM users ORDER BY id");
    }

    public function getById($id) {
        return $this->db->fetch("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public function create($data) {
        $sql = "INSERT INTO users (username, email, role) VALUES (?, ?, ?) RETURNING id";
        $this->db->query($sql, [
            $data['username'],
            $data['email'] ?? null,
            $data['role'] ?? 'user'
        ]);
        
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $fields = [];
        $params = [];
        
        // Получаем текущие данные пользователя
        $currentUser = $this->getById($id);
        if (!$currentUser) {
            return false;
        }

        // Проверяем, изменяется ли username
        if (isset($data['username']) && $data['username'] !== $currentUser['username']) {
            // Проверяем, существует ли уже пользователь с таким username
            $existingUser = $this->db->fetch("SELECT id FROM users WHERE username = ?", [$data['username']]);
            if ($existingUser) {
                // Если username уже занят, не включаем его в обновление
                // и можно было бы выбросить ошибку, но мы просто пропустим это поле
            } else {
                $fields[] = "username = ?";
                $params[] = $data['username'];
            }
        }

        if (isset($data['email'])) {
            $fields[] = "email = ?";
            $params[] = $data['email'];
        }

        if (isset($data['role'])) {
            $fields[] = "role = ?";
            $params[] = $data['role'];
        }

        if (empty($fields)) {
            return false;
        }

        $params[] = $id;
        $sql = "UPDATE users SET " . implode(", ", $fields) . " WHERE id = ?";
        
        return $this->db->execute($sql, $params) > 0;
    }

    public function delete($id) {
        $sql = "DELETE FROM users WHERE id = ?";
        return $this->db->execute($sql, [$id]) > 0;
    }

    public function getFollowers($userId) {
        $sql = "SELECT u.* FROM users u 
                JOIN follows f ON u.id = f.follower_id 
                WHERE f.followed_id = ?";
        return $this->db->fetchAll($sql, [$userId]);
    }

    public function getFollowing($userId) {
        $sql = "SELECT u.* FROM users u 
                JOIN follows f ON u.id = f.followed_id 
                WHERE f.follower_id = ?";
        return $this->db->fetchAll($sql, [$userId]);
    }
}