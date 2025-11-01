# Домашняя бухгалтерия

Приложение для учета доходов и расходов, разработанное на Laravel (Backend) и Vue.js (Frontend).

## Технологии

- **Backend**: Laravel 12, PostgreSQL, Laravel Sanctum
- **Frontend**: Vue.js 3, TypeScript, Vite, Pinia, Vue Router

## Настройка и запуск

### Предварительные требования

- PHP 8.2+
- Composer
- PostgreSQL
- Node.js 20+ и npm

### Backend (Laravel)

1. Перейдите в директорию backend:
```bash
cd backend
```

2. Настройте файл `.env`:
```bash
# Скопируйте .env.example в .env (если еще не скопирован)
# Настройте подключение к PostgreSQL:
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=home_accounting
DB_USERNAME=postgres
DB_PASSWORD=your_password

# Настройте Sanctum для SPA:
SANCTUM_STATEFUL_DOMAINS=localhost:5173,127.0.0.1:5173

# Настройте сессии:
SESSION_DOMAIN=localhost
```

3. Установите зависимости (если еще не установлены):
```bash
composer install
```

4. Запустите миграции и сидеры:
```bash
php artisan migrate
php artisan db:seed
```

5. Запустите сервер разработки:
```bash
php artisan serve
```

Backend будет доступен по адресу: `http://localhost:8000`

### Frontend (Vue.js)

1. Откройте новое окно терминала и перейдите в директорию frontend:
```bash
cd frontend
```

2. Установите зависимости (если еще не установлены):
```bash
npm install
```

3. Запустите dev сервер:
```bash
npm run dev
```

Frontend будет доступен по адресу: `http://localhost:5173`

## Использование

1. Откройте браузер и перейдите на `http://localhost:5173`
2. Зарегистрируйтесь или войдите в систему
3. Начните добавлять транзакции (доходы/расходы)
4. Просматривайте историю и статистику

## API Endpoints

### Аутентификация
- `POST /api/register` - Регистрация
- `POST /api/login` - Вход
- `POST /api/logout` - Выход
- `GET /api/user` - Получить текущего пользователя

### Транзакции
- `GET /api/transactions` - Список транзакций
- `POST /api/transactions` - Создать транзакцию
- `GET /api/transactions/{id}` - Получить транзакцию
- `PUT /api/transactions/{id}` - Обновить транзакцию
- `DELETE /api/transactions/{id}` - Удалить транзакцию

### Категории
- `GET /api/categories` - Список категорий
- `POST /api/categories` - Создать категорию
- `DELETE /api/categories/{id}` - Удалить категорию

### Статистика
- `GET /api/statistics/monthly` - Ежемесячная статистика
- `GET /api/statistics/summary` - Общая статистика

## Структура проекта

```
Case1/
├── backend/          # Laravel API
│   ├── app/
│   ├── database/
│   └── routes/
└── frontend/         # Vue.js SPA
    └── src/
        ├── components/
        ├── views/
        ├── services/
        └── stores/
```

## Примечания

- Убедитесь, что PostgreSQL запущен и база данных создана
- Frontend настроен для проксирования запросов к API через Vite
- Все API endpoints требуют аутентификации (кроме register/login)


