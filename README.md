# Тестовый проект

Тестовый проект с RESTful API для регистрации пользователей с возможностью загрузки аватара, построенное на **Laravel 12** с использованием **Redis** для хранения данных. Проект полностью контейнеризирован с помощью **Docker** и следует современным best practices разработки.

## 🚀 Возможности

- Регистрация пользователей с уникальным nickname
- Загрузка аватара в формате base64 (поддержка JPEG, PNG)
- Валидация MIME-типа и размера изображения
- Хранение данных в Redis
- Rate limiting (5 запросов в минуту)
- Автоматическая очистка устаревших записей (старше 1 часа)
- HTML-интерфейс для просмотра зарегистрированных пользователей
- Полное покрытие кода тестами

## 🛠 Технологический стек

- **Laravel 12** - PHP фреймворк
- **Redis** - хранилище данных
- **Docker** - контейнеризация
- **PHPUnit** - тестирование
- **Laravel Pint** - форматирование кода
- **Rector** - рефакторинг
- **Larastan** - статический анализ
- **L5-Swagger** - документация API

## 📚 Документация API

После запуска проекта документация API доступна по адресу:

http://localhost/api/documentation

## 🧪 Тестирование
Проект имеет 100% покрытие кода тестами. Запуск тестов:

```bash
./vendor/bin/sail artisan test

# Unit тесты
./vendor/bin/sail artisan test --testsuite=Unit

# Feature тесты
./vendor/bin/sail artisan test --testsuite=Feature

# С покрытием кода
./vendor/bin/sail artisan test --coverage
```

## 🔍 Качество кода

### Laravel Pint (Code Style Fixer)
```bash
./vendor/bin/sail pint --parallel
```

### Rector (Автоматический рефакторинг)
```bash
./vendor/bin/rector process
```
### Larastan (Статический анализ)
```bash
./vendor/bin/phpstan analyse
```
