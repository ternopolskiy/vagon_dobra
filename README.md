# 🚀 VAGON API

## 📋 Описание проекта

Этот проект представляет собой RESTful API для социальной платформы, разработанный с использованием PHP и PostgreSQL. API позволяет управлять пользователями, постами и подписками (follows) в социальной сети.

## 🗂️ Структура базы данных

Ниже представлена ER-диаграмма базы данных проекта:

![ER-диаграмма](img/ER-diagramm.png)

База данных состоит из трех основных таблиц:
- **users** - информация о пользователях
- **posts** - посты пользователей
- **follows** - связи подписок между пользователями

## 🛠️ Технологии

- PHP 7.4+
- PostgreSQL
- Apache
- XAMPP (для локальной разработки)

## ⚙️ Установка и настройка

### Требования
- XAMPP с PHP 7.4+ и Apache
- PostgreSQL

### Шаги установки

1. **Клонирование репозитория**
   ```
   git clone https://github.com/ternopolskiy/vagon_dobra.git
   ```

2. **Настройка базы данных**
   - Создайте базу данных PostgreSQL
   - Импортируйте структуру из SQL-файла (если есть) или создайте таблицы согласно ER-диаграмме

3. **Настройка конфигурации**
   - Отредактируйте файл `config/database.php` с вашими учетными данными PostgreSQL

4. **Настройка Apache**

   **Вариант A — Alias (рекомендуется):**
   1. Откройте `C:\xampp\apache\conf\httpd.conf` и убедитесь, что активен модуль переадресации: 
      ```
      LoadModule rewrite_module modules/mod_rewrite.so
      ```
   2. В `C:\xampp\apache\conf\extra\httpd-vhosts.conf` добавьте:
      ```
      Alias /api "C:/path/to/your/project"
      <Directory "C:/path/to/your/project">
          Options Indexes FollowSymLinks
          AllowOverride All
          Require all granted
      </Directory>
      ```
   3. Перезапустите Apache

   **Вариант B — Папка в htdocs:**
   1. Скопируйте проект в `C:\xampp\htdocs\api`
   2. Убедитесь, что в корне проекта есть `.htaccess` с правильными настройками

5. **Проверка установки**
   - Откройте в браузере `http://localhost:81/api/users` (или другой порт, если настроен иначе)
   - Должен вернуться JSON-ответ со списком пользователей (или пустой массив)

## 📚 API Endpoints

### Пользователи (Users)

#### Получение всех пользователей
- **URL**: `/api/users`
- **Метод**: GET
- **Пример ответа**:
  ```json
  {
    "users": [
      {
        "id": 1,
        "username": "user1",
        "email": "user1@example.com",
        "role": "user",
        "created_at": "2023-05-01T12:00:00Z"
      }
    ]
  }
  ```

#### Получение пользователя по ID
- **URL**: `/api/users/{id}`
- **Метод**: GET
- **Пример**:

![Получение пользователя по ID](img/get_user_by_id.png)

#### Создание пользователя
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
- **Пример**:

![Добавление пользователя](img/users_add.png)

### Посты (Posts)

#### Получение всех постов
- **URL**: `/api/posts`
- **Метод**: GET

#### Получение поста по ID
- **URL**: `/api/posts/{id}`
- **Метод**: GET

#### Создание поста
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

### Подписки (Follows)

#### Подписаться на пользователя
- **URL**: `/api/follows`
- **Метод**: POST
- **Тело запроса**:
  ```json
  {
    "follower_id": 1,
    "followed_id": 2
  }
  ```

#### Получение подписчиков пользователя
- **URL**: `/api/users/{id}/followers`
- **Метод**: GET
- **Пример**:

![Получение подписчиков](img/get_followers_by_id.png)

#### Получение подписок пользователя
- **URL**: `/api/users/{id}/following`
- **Метод**: GET
- **Пример**:

![Получение подписок](img/get_following_by_id.png)

#### Отписаться от пользователя
- **URL**: `/api/follows/{follower_id}/{followed_id}`
- **Метод**: DELETE

## 🔍 Примеры использования

### Создание пользователя
```
POST http://localhost:81/api/users
Content-Type: application/json

{
  "username": "john_doe",
  "email": "john@example.com",
  "role": "user"
}
```

### Создание поста
```
POST http://localhost:81/api/posts
Content-Type: application/json

{
  "title": "Мой первый пост",
  "body": "Это содержание моего первого поста",
  "user_id": 1,
  "status": "published"
}
```

### Подписка на пользователя
```
POST http://localhost:81/api/follows
Content-Type: application/json

{
  "follower_id": 1,
  "followed_id": 2
}
```

## 🧪 Тестирование

Для тестирования API рекомендуется использовать Postman или аналогичный инструмент. В репозитории есть файл `postman_examples.md` с примерами запросов.

## 📝 Структура проекта

```
├── config/
│   └── database.php         # Конфигурация базы данных
├── controllers/
│   ├── UserController.php   # Контроллер пользователей
│   ├── PostController.php   # Контроллер постов
│   └── FollowController.php # Контроллер подписок
├── core/
│   ├── Database.php         # Класс для работы с БД
│   └── Response.php         # Класс для формирования ответов
├── models/
│   ├── User.php             # Модель пользователя
│   ├── Post.php             # Модель поста
│   └── Follow.php           # Модель подписки
├── .htaccess                # Настройки Apache
├── index.php                # Точка входа и роутер
└── API_documentation.md     # Подробная документация API
```

## 📜 Лицензия

MIT

## 👨‍💻 Автор

ternopolskiy
