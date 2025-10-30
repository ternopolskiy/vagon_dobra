# API Документация социальной платформы

## Общая информация

Базовый URL: `http://localhost:81/api`

Все запросы и ответы используют формат JSON.

## Настройка (XAMPP)

Чтобы API корректно работало по адресу `/api/...`, настройте Apache одним из способов:

- Вариант A — Alias (быстрее всего):
  1. Откройте `C:\xampp\apache\conf\httpd.conf` и убедитесь, что активен модуль переадресации: `LoadModule rewrite_module modules/mod_rewrite.so`
  2. В `C:\xampp\apache\conf\extra\httpd-vhosts.conf` добавьте:
     ```
     Alias /api "C:/Users/Acer/Desktop/vagon_govna"
     <Directory "C:/Users/Acer/Desktop/vagon_govna">
         Options Indexes FollowSymLinks
         AllowOverride All
         Require all granted
     </Directory>
     ```
  3. Перезапустите Apache (порт 81, если настроен).

- Вариант B — Папка в htdocs:
  1. Скопируйте проект в `C:\xampp\htdocs\api`
  2. Убедитесь, что в корне проекта есть `.htaccess` с:
     ```
     RewriteEngine On
     RewriteCond %{REQUEST_FILENAME} !-f
     RewriteCond %{REQUEST_FILENAME} !-d
     RewriteRule ^(.*)$ index.php [QSA,L]
     ```
  3. Открывайте `http://localhost:81/api/...`

Роутер поддерживает префикс `/api` автоматически.

## Пользователи (Users)

### Получение всех пользователей

- **URL**: `/api/users`
- **Метод**: GET
- **Ответ**: 
  ```json
  {
    "users": [
      {
        "id": 1,
        "username": "user1",
        "email": "user1@example.com",
        "role": "user",
        "created_at": "2023-05-01T12:00:00Z"
      },
      ...
    ]
  }
  ```

### Получение пользователя по ID

- **URL**: `/api/users/{id}`
- **Метод**: GET
- **Ответ**: 
  ```json
  {
    "user": {
      "id": 1,
      "username": "user1",
      "email": "user1@example.com",
      "role": "user",
      "created_at": "2023-05-01T12:00:00Z"
    }
  }
  ```

### Создание пользователя

- **URL**: `/api/users`
- **Метод**: POST
- **Тело запроса**:
  ```json
  {
    "username": "newuser",
    "email": "newuser@example.com",
    "role": "user"
  }
  ```
- **Ответ**: 
  ```json
  {
    "user": {
      "id": 3,
      "username": "newuser",
      "email": "newuser@example.com",
      "role": "user",
      "created_at": "2023-05-03T15:30:00Z"
    }
  }
  ```

### Обновление пользователя

- **URL**: `/api/users/{id}`
- **Метод**: PUT
- **Тело запроса**:
  ```json
  {
    "email": "updated@example.com",
    "role": "admin"
  }
  ```
- **Ответ**: 
  ```json
  {
    "user": {
      "id": 1,
      "username": "user1",
      "email": "updated@example.com",
      "role": "admin",
      "created_at": "2023-05-01T12:00:00Z"
    }
  }
  ```

### Удаление пользователя

- **URL**: `/api/users/{id}`
- **Метод**: DELETE
- **Ответ**: 
  ```json
  {
    "success": true
  }
  ```

### Получение подписчиков пользователя

- **URL**: `/api/users/{id}/followers`
- **Метод**: GET
- **Ответ**: 
  ```json
  {
    "followers": [
      {
        "id": 2,
        "username": "user2",
        "email": "user2@example.com",
        "role": "user",
        "created_at": "2023-05-02T10:00:00Z"
      },
      ...
    ]
  }
  ```

### Получение подписок пользователя

- **URL**: `/api/users/{id}/following`
- **Метод**: GET
- **Ответ**: 
  ```json
  {
    "following": [
      {
        "id": 3,
        "username": "user3",
        "email": "user3@example.com",
        "role": "user",
        "created_at": "2023-05-03T14:00:00Z"
      },
      ...
    ]
  }
  ```

## Посты (Posts)

### Получение всех постов

- **URL**: `/api/posts`
- **Метод**: GET
- **Ответ**: 
  ```json
  {
    "posts": [
      {
        "id": 1,
        "title": "Первый пост",
        "body": "Содержание первого поста",
        "user_id": 1,
        "status": "published",
        "created_at": "2023-05-01T13:00:00Z",
        "updated_at": null
      },
      ...
    ]
  }
  ```

### Получение поста по ID

- **URL**: `/api/posts/{id}`
- **Метод**: GET
- **Ответ**: 
  ```json
  {
    "post": {
      "id": 1,
      "title": "Первый пост",
      "body": "Содержание первого поста",
      "user_id": 1,
      "status": "published",
      "created_at": "2023-05-01T13:00:00Z",
      "updated_at": null
    }
  }
  ```

### Получение постов пользователя

- **URL**: `/api/users/{id}/posts`
- **Метод**: GET
- **Ответ**: 
  ```json
  {
    "posts": [
      {
        "id": 1,
        "title": "Первый пост",
        "body": "Содержание первого поста",
        "user_id": 1,
        "status": "published",
        "created_at": "2023-05-01T13:00:00Z",
        "updated_at": null
      },
      ...
    ]
  }
  ```

### Создание поста

- **URL**: `/api/posts`
- **Метод**: POST
- **Тело запроса**:
  ```json
  {
    "title": "Новый пост",
    "body": "Содержание нового поста",
    "user_id": 1,
    "status": "draft"
  }
  ```
- **Ответ**: 
  ```json
  {
    "post": {
      "id": 3,
      "title": "Новый пост",
      "body": "Содержание нового поста",
      "user_id": 1,
      "status": "draft",
      "created_at": "2023-05-03T16:00:00Z",
      "updated_at": null
    }
  }
  ```

### Обновление поста

- **URL**: `/api/posts/{id}`
- **Метод**: PUT
- **Тело запроса**:
  ```json
  {
    "title": "Обновленный заголовок",
    "status": "published"
  }
  ```
- **Ответ**: 
  ```json
  {
    "post": {
      "id": 1,
      "title": "Обновленный заголовок",
      "body": "Содержание первого поста",
      "user_id": 1,
      "status": "published",
      "created_at": "2023-05-01T13:00:00Z",
      "updated_at": "2023-05-03T17:00:00Z"
    }
  }
  ```

### Удаление поста

- **URL**: `/api/posts/{id}`
- **Метод**: DELETE
- **Ответ**: 
  ```json
  {
    "success": true
  }
  ```

## Подписки (Follows)

### Создание подписки

- **URL**: `/api/follows`
- **Метод**: POST
- **Тело запроса**:
  ```json
  {
    "follower_id": 1,
    "followed_id": 2
  }
  ```
- **Ответ**: 
  ```json
  {
    "success": true
  }
  ```

### Проверка существования подписки

- **URL**: `/api/follows/{follower_id}/{followed_id}`
- **Метод**: GET
- **Ответ**: 
  ```json
  {
    "exists": true
  }
  ```

### Удаление подписки

- **URL**: `/follows/{follower_id}/{followed_id}`
- **Метод**: DELETE
- **Ответ**: 
  ```json
  {
    "success": true
  }
  ```

## Коды ошибок

- **400** - Неверный запрос (например, отсутствуют обязательные поля)
- **404** - Ресурс не найден
- **405** - Метод не поддерживается
- **500** - Внутренняя ошибка сервера