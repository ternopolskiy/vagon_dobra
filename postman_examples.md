# Примеры запросов для Postman

## Настройка Postman

1. Установите Postman с официального сайта: https://www.postman.com/downloads/
2. Создайте новую коллекцию "Social Platform API"
3. Установите базовый URL: `http://localhost:81`

## Примеры запросов

### Пользователи

#### Получение всех пользователей
- **Метод**: GET
- **URL**: `http://localhost:81/users`

#### Получение пользователя по ID
- **Метод**: GET
- **URL**: `http://localhost:81/users/1`

#### Создание пользователя
- **Метод**: POST
- **URL**: `http://localhost:81/users`
- **Headers**: Content-Type: application/json
- **Body** (raw JSON):
```json
{
  "username": "newuser",
  "email": "newuser@example.com",
  "role": "user"
}
```

#### Обновление пользователя
- **Метод**: PUT
- **URL**: `http://localhost:81/users/1`
- **Headers**: Content-Type: application/json
- **Body** (raw JSON):
```json
{
  "email": "updated@example.com",
  "role": "admin"
}
```

#### Удаление пользователя
- **Метод**: DELETE
- **URL**: `http://localhost:81/users/1`

#### Получение подписчиков пользователя
- **Метод**: GET
- **URL**: `http://localhost:81/users/1/followers`

#### Получение подписок пользователя
- **Метод**: GET
- **URL**: `http://localhost:81/users/1/following`

### Посты

#### Получение всех постов
- **Метод**: GET
- **URL**: `http://localhost/api/posts`

#### Получение поста по ID
- **Метод**: GET
- **URL**: `http://localhost/api/posts/1`

#### Получение постов пользователя
- **Метод**: GET
- **URL**: `http://localhost/api/users/1/posts`

#### Создание поста
- **Метод**: POST
- **URL**: `http://localhost/api/posts`
- **Headers**: Content-Type: application/json
- **Body** (raw JSON):
```json
{
  "title": "Новый пост",
  "body": "Содержание нового поста",
  "user_id": 1,
  "status": "draft"
}
```

#### Обновление поста
- **Метод**: PUT
- **URL**: `http://localhost/api/posts/1`
- **Headers**: Content-Type: application/json
- **Body** (raw JSON):
```json
{
  "title": "Обновленный заголовок",
  "status": "published"
}
```

#### Удаление поста
- **Метод**: DELETE
- **URL**: `http://localhost/api/posts/1`

### Подписки

#### Создание подписки
- **Метод**: POST
- **URL**: `http://localhost/api/follows`
- **Headers**: Content-Type: application/json
- **Body** (raw JSON):
```json
{
  "follower_id": 1,
  "followed_id": 2
}
```

#### Проверка существования подписки
- **Метод**: GET
- **URL**: `http://localhost/api/follows/1/2`

#### Удаление подписки
- **Метод**: DELETE
- **URL**: `http://localhost/api/follows/1/2`

## Тестирование API

### Последовательность тестирования

1. Создайте нескольких пользователей
2. Создайте посты от имени разных пользователей
3. Создайте подписки между пользователями
4. Проверьте получение списка подписчиков и подписок
5. Проверьте получение постов конкретного пользователя
6. Обновите информацию о пользователе и посте
7. Удалите подписку и проверьте, что она удалена
8. Удалите пост и проверьте, что он удален
9. Удалите пользователя и проверьте каскадное удаление его постов и подписок

### Настройка XAMPP для работы с API

1. Установите XAMPP с официального сайта: https://www.apachefriends.org/download.html
2. Запустите Apache через панель управления XAMPP
3. Скопируйте все файлы проекта в директорию `C:\xampp\htdocs\api` (или создайте виртуальный хост)
4. Убедитесь, что PostgreSQL запущен и база данных создана
5. Откройте браузер и проверьте доступность API по адресу `http://localhost/api/users`