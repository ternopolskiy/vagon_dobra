<?php
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../core/Response.php';

class PostController {
    private $postModel;

    public function __construct() {
        $this->postModel = new Post();
    }

    public function getAll() {
        $posts = $this->postModel->getAll();
        Response::json(['posts' => $posts]);
    }

    public function getById($id) {
        $post = $this->postModel->getById($id);
        
        if (!$post) {
            Response::error('Пост не найден', 404);
        }
        
        Response::json(['post' => $post]);
    }

    public function getByUserId($userId) {
        $posts = $this->postModel->getByUserId($userId);
        Response::json(['posts' => $posts]);
    }

    public function create() {
        try {
            // Получаем данные из запроса
            $rawInput = file_get_contents('php://input');
            error_log("POST /posts - Получены данные: " . $rawInput);
            
            $data = json_decode($rawInput, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                error_log("Ошибка JSON: " . json_last_error_msg());
                Response::error('Некорректный JSON: ' . json_last_error_msg(), 400);
                return;
            }
            
            error_log("Декодированные данные: " . print_r($data, true));
            
            // Проверяем обязательные поля
            if (!isset($data['title']) || empty($data['title'])) {
                error_log("Отсутствует обязательное поле title");
                Response::error('Заголовок поста обязателен', 400);
                return;
            }
            
            if (!isset($data['user_id']) || empty($data['user_id'])) {
                error_log("Отсутствует обязательное поле user_id");
                Response::error('ID пользователя обязателен', 400);
                return;
            }
            
            // Создаем пост
            error_log("Вызов модели для создания поста");
            $postId = $this->postModel->create($data);
            
            error_log("Результат создания поста: " . ($postId ? $postId : 'null'));
            
            if (!$postId) {
                error_log("Ошибка при создании поста");
                Response::error('Ошибка при создании поста', 500);
                return;
            }
            
            // Получаем созданный пост
            $post = $this->postModel->getById($postId);
            error_log("Получен созданный пост: " . print_r($post, true));
            
            // Отправляем ответ
            Response::json(['post' => $post, 'message' => 'Пост успешно создан'], 201);
        } catch (Exception $e) {
            error_log("Исключение при создании поста: " . $e->getMessage());
            Response::error('Внутренняя ошибка сервера: ' . $e->getMessage(), 500);
        }
    }

    public function update($id) {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data)) {
            Response::error('Нет данных для обновления');
        }
        
        $success = $this->postModel->update($id, $data);
        
        if (!$success) {
            Response::error('Пост не найден или нет данных для обновления', 404);
        }
        
        $post = $this->postModel->getById($id);
        Response::json(['post' => $post]);
    }

    public function delete($id) {
        $success = $this->postModel->delete($id);
        
        if (!$success) {
            Response::error('Пост не найден', 404);
        }
        
        Response::json(['success' => true]);
    }
}