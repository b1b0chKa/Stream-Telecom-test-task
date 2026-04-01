# URL Shortener

## Запуск

```bash
composer install
cp .env.example .env
php artisan key:generate

# настройте БД в .env
php artisan migrate

php artisan serve
````

Приложение: [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## Использование

### Создать короткую ссылку

```bash
curl -X POST http://127.0.0.1:8000/api/shorten \
-H "Content-Type: application/json" \
-d '{"url":"https://google.com"}'
```

Ответ:

```json
{
  "short_url": "http://127.0.0.1:8000/Ab3Xk9"
}
```

---

### Перейти по ссылке

Откройте в браузере:

```
http://127.0.0.1:8000/{code}
```

Произойдёт редирект на оригинальный URL.
