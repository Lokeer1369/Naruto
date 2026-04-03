# API Documentation

## Categories

### GET /api/categories/list.php
Получить список всех категорий.

**Ответ**: JSON массив объектов категорий.

### GET /api/categories/get.php?id={id}
Получить категорию по id.

**Параметры**: id (int) или slug (string).

### POST /api/categories/create.php
Создать новую категорию.

**Тело запроса (JSON)**:
{
    "name": "Название",
    "description": "Описание",
    "slug": "slug",
    "image": "url"
}

### PUT /api/categories/update.php
Обновить категорию.

**Тело запроса (JSON)**:
{
    "id": 1,
    "name": "Новое название"
}

### DELETE /api/categories/delete.php?id={id}
Удалить категорию.

## Products

Аналогично с параметрами фильтрации.

...