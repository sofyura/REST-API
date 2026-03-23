# Task Management API

Простое RESTful API для управления списком задач, разработанное на фреймворке Laravel 11.

## Технологический стек
* **PHP** 8.3
* **Framework:** Laravel 11
* **Database:** SQLite
* **Инструменты:** Eloquent ORM, Laravel Sanctum (подготовлено).

## Функционал
Реализован полный цикл CRUD для сущности "Задача" (Task):
* Создание задачи с валидацией входящих данных.
* Получение списка всех задач.
* Просмотр детальной информации по конкретной задаче.
* Частичное или полное обновление (включая смену статуса).
* Удаление записи.

## Установка и запуск
1. Склонируйте репозиторий:
   ```bash
   git clone <ссылка_на_ваш_репозиторий>
   cd todo-app
2. Установите зависимости:
   ```bash
   composer install
3. Настройте окружение:
   ```bash
   cp .env.example .env
   # Убедитесь, что в .env установлены настройки для SQLite:
   # DB_CONNECTION=sqlite**
4. Подготовьте базу данных:
   ```bash
   touch database/database.sqlite
   php artisan migrate
5. Запустите локальный сервер:
   ```bash
   php artisan serve

## API Эндпоинты
Метод      URL	            Описание
GET	    /api/tasks	      Получить список всех задач
POST	  /api/tasks	      Создать новую задачу
GET	    /api/tasks/{id}	  Получить задачу по ID
PUT	    /api/tasks/{id}	  Обновить задачу
DELETE	/api/tasks/{id}	  Удалить задачу
