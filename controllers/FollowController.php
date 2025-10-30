<?php
require_once __DIR__ . '/../models/Follow.php';
require_once __DIR__ . '/../core/Response.php';

class FollowController {
    private $followModel;

    public function __construct() {
        $this->followModel = new Follow();
    }

    public function create() {
        try {
            // Получаем данные из запроса
            $rawInput = file_get_contents('php://input');
            error_log("POST /follows - Получены данные: " . $rawInput);
            
            $data = json_decode($rawInput, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                error_log("Ошибка JSON: " . json_last_error_msg());
                Response::error('Некорректный JSON: ' . json_last_error_msg(), 400);
                return;
            }
            
            error_log("Декодированные данные: " . print_r($data, true));
            
            // Проверяем обязательные поля
            if (!isset($data['follower_id']) || !isset($data['followed_id'])) {
                error_log("Отсутствуют обязательные поля follower_id или followed_id");
                Response::error('ID подписчика и ID подписываемого обязательны', 400);
                return;
            }
            
            if ($data['follower_id'] == $data['followed_id']) {
                error_log("Попытка подписаться на самого себя");
                Response::error('Нельзя подписаться на самого себя', 400);
                return;
            }
            
            // Создаем подписку
            $success = $this->followModel->create($data['follower_id'], $data['followed_id']);
            
            if (!$success) {
                error_log("Ошибка при создании подписки");
                Response::error('Ошибка при создании подписки или подписка уже существует', 400);
                return;
            }
            
            // Отправляем успешный ответ
            Response::json(['success' => true, 'message' => 'Подписка успешно создана'], 201);
        } catch (Exception $e) {
            error_log("Исключение при создании подписки: " . $e->getMessage());
            Response::error('Внутренняя ошибка сервера: ' . $e->getMessage(), 500);
        }
    }

    public function delete($followerId, $followedId) {
        $success = $this->followModel->delete($followerId, $followedId);
        
        if (!$success) {
            Response::error('Подписка не найдена', 404);
        }
        
        Response::json(['success' => true]);
    }

    public function check($followerId, $followedId) {
        $exists = $this->followModel->exists($followerId, $followedId);
        Response::json(['exists' => $exists]);
    }
}