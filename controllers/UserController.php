<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../core/Response.php';

class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function getAll() {
        $users = $this->userModel->getAll();
        Response::json(['users' => $users]);
    }

    public function getById($id) {
        $user = $this->userModel->getById($id);
        
        if (!$user) {
            Response::error('Пользователь не найден', 404);
        }
        
        Response::json(['user' => $user]);
    }

    public function create() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['username']) || empty($data['username'])) {
            Response::error('Имя пользователя обязательно');
        }
        
        $userId = $this->userModel->create($data);
        
        if (!$userId) {
            Response::error('Ошибка при создании пользователя', 500);
        }
        
        $user = $this->userModel->getById($userId);
        Response::json(['user' => $user], 201);
    }

    public function update($id) {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data)) {
            Response::error('Нет данных для обновления');
        }
        
        $success = $this->userModel->update($id, $data);
        
        if (!$success) {
            Response::error('Пользователь не найден или нет данных для обновления', 404);
        }
        
        $user = $this->userModel->getById($id);
        Response::json(['user' => $user]);
    }

    public function delete($id) {
        $success = $this->userModel->delete($id);
        
        if (!$success) {
            Response::error('Пользователь не найден', 404);
        }
        
        Response::json(['success' => true]);
    }

    public function getFollowers($id) {
        $followers = $this->userModel->getFollowers($id);
        Response::json(['followers' => $followers]);
    }

    public function getFollowing($id) {
        $following = $this->userModel->getFollowing($id);
        Response::json(['following' => $following]);
    }
}