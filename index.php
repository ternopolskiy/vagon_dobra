<?php
// Включаем отображение ошибок для разработки
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Заголовки CORS для API
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Обработка предварительных запросов OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('HTTP/1.1 200 OK');
    exit;
}

// Подключаем необходимые файлы
require_once __DIR__ . '/core/Response.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/PostController.php';
require_once __DIR__ . '/controllers/FollowController.php';

// Получаем URI запроса
$requestUri = $_SERVER['REQUEST_URI'];

// Обрабатываем URI и разбиваем на части
$path = parse_url($requestUri, PHP_URL_PATH);
$path = trim($path, '/');
$pathParts = explode('/', $path);

// Поддержка префикса /api (делает /api/users эквивалентным /users)
if (isset($pathParts[0]) && $pathParts[0] === 'api') {
    $pathParts = array_slice($pathParts, 1);
}

// Получаем метод запроса
$method = $_SERVER['REQUEST_METHOD'];

// Маршрутизация запросов
try {
    // Пользователи
    if ($pathParts[0] === 'users') {
        $userController = new UserController();
        
        if (count($pathParts) === 1) {
            // /api/users
            if ($method === 'GET') {
                $userController->getAll();
            } elseif ($method === 'POST') {
                $userController->create();
            } else {
                Response::error('Метод не поддерживается', 405);
            }
        } elseif (count($pathParts) === 2) {
            // /api/users/{id}
            $userId = $pathParts[1];
            
            if ($method === 'GET') {
                $userController->getById($userId);
            } elseif ($method === 'PUT') {
                $userController->update($userId);
            } elseif ($method === 'DELETE') {
                $userController->delete($userId);
            } else {
                Response::error('Метод не поддерживается', 405);
            }
        } elseif (count($pathParts) === 3 && $pathParts[2] === 'followers') {
            // /api/users/{id}/followers
            $userId = $pathParts[1];
            
            if ($method === 'GET') {
                $userController->getFollowers($userId);
            } else {
                Response::error('Метод не поддерживается', 405);
            }
        } elseif (count($pathParts) === 3 && $pathParts[2] === 'following') {
            // /api/users/{id}/following
            $userId = $pathParts[1];
            
            if ($method === 'GET') {
                $userController->getFollowing($userId);
            } else {
                Response::error('Метод не поддерживается', 405);
            }
        } elseif (count($pathParts) === 3 && $pathParts[2] === 'posts') {
            // /api/users/{id}/posts
            $userId = $pathParts[1];
            $postController = new PostController();
            
            if ($method === 'GET') {
                $postController->getByUserId($userId);
            } else {
                Response::error('Метод не поддерживается', 405);
            }
        } else {
            Response::error('Неверный путь', 404);
        }
    }
    // Посты
    elseif ($pathParts[0] === 'posts') {
        $postController = new PostController();
        
        if (count($pathParts) === 1) {
            // /api/posts
            if ($method === 'GET') {
                $postController->getAll();
            } elseif ($method === 'POST') {
                $postController->create();
            } else {
                Response::error('Метод не поддерживается', 405);
            }
        } elseif (count($pathParts) === 2) {
            // /api/posts/{id}
            $postId = $pathParts[1];
            
            if ($method === 'GET') {
                $postController->getById($postId);
            } elseif ($method === 'PUT') {
                $postController->update($postId);
            } elseif ($method === 'DELETE') {
                $postController->delete($postId);
            } else {
                Response::error('Метод не поддерживается', 405);
            }
        } else {
            Response::error('Неверный путь', 404);
        }
    }
    // Подписки
    elseif ($pathParts[0] === 'follows') {
        $followController = new FollowController();
        
        if (count($pathParts) === 1) {
            // /api/follows
            if ($method === 'POST') {
                $followController->create();
            } else {
                Response::error('Метод не поддерживается', 405);
            }
        } elseif (count($pathParts) === 3) {
            // /api/follows/{follower_id}/{followed_id}
            $followerId = $pathParts[1];
            $followedId = $pathParts[2];
            
            if ($method === 'GET') {
                $followController->check($followerId, $followedId);
            } elseif ($method === 'DELETE') {
                $followController->delete($followerId, $followedId);
            } else {
                Response::error('Метод не поддерживается', 405);
            }
        } else {
            Response::error('Неверный путь', 404);
        }
    }
    // Неизвестный путь
    else {
        Response::error('Неверный путь API', 404);
    }
} catch (Exception $e) {
    Response::error('Внутренняя ошибка сервера: ' . $e->getMessage(), 500);
}