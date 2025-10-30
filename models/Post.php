<?php
require_once __DIR__ . '/../core/Database.php';

class Post {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        return $this->db->fetchAll("SELECT * FROM posts ORDER BY created_at DESC");
    }

    public function getById($id) {
        return $this->db->fetch("SELECT * FROM posts WHERE id = ?", [$id]);
    }

    public function getByUserId($userId) {
        return $this->db->fetchAll("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC", [$userId]);
    }

    public function create($data) {
        try {
            error_log("Post::create - Начало создания поста: " . print_r($data, true));
            
            $title = $data['title'];
            $content = isset($data['body']) ? $data['body'] : null;
            $user_id = $data['user_id'];
            $status = isset($data['status']) ? $data['status'] : 'draft';
            
            // Используем RETURNING id для PostgreSQL
            $sql = "INSERT INTO posts (title, body, user_id, status) 
                    VALUES (:title, :content, :user_id, :status) 
                    RETURNING id";
            
            error_log("SQL запрос: " . $sql);
            // Используем обертку Database::query с именованными параметрами
            $stmt = $this->db->query($sql, [
                ':title' => $title,
                ':content' => $content,
                ':user_id' => $user_id,
                ':status' => $status
            ]);

            if ($stmt) {
                // Получаем ID напрямую из результата запроса (RETURNING id)
                $result = $stmt->fetch();
                error_log("Результат запроса: " . print_r($result, true));
                
                if ($result && isset($result['id'])) {
                    error_log("Пост успешно создан с ID: " . $result['id']);
                    return $result['id'];
                } else {
                    error_log("Не удалось получить ID созданного поста");
                    return false;
                }
            } else {
                error_log("Ошибка выполнения запроса при создании поста");
                return false;
            }
        } catch (Exception $e) {
            error_log("Исключение при создании поста: " . $e->getMessage());
            return false;
        }
    }

    public function update($id, $data) {
        $fields = [];
        $params = [];

        if (isset($data['title'])) {
            $fields[] = "title = ?";
            $params[] = $data['title'];
        }

        if (isset($data['body'])) {
            $fields[] = "body = ?";
            $params[] = $data['body'];
        }

        if (isset($data['status'])) {
            $fields[] = "status = ?";
            $params[] = $data['status'];
        }

        if (empty($fields)) {
            return false;
        }

        $fields[] = "updated_at = now()";
        $params[] = $id;
        $sql = "UPDATE posts SET " . implode(", ", $fields) . " WHERE id = ?";
        
        return $this->db->execute($sql, $params) > 0;
    }

    public function delete($id) {
        $sql = "DELETE FROM posts WHERE id = ?";
        return $this->db->execute($sql, [$id]) > 0;
    }
}