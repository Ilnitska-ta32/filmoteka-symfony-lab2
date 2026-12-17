# Filmoteca — Лабораторна робота №2

Навчальний вебсервіс-каталог фільмів на Symfony 7.4, Doctrine ORM, Twig та EasyAdmin. Python-клієнт читає дані з JSON API.

## Вимоги

- PHP 8.3 з розширеннями `pdo_mysql`, `mbstring`, `ctype`, `iconv`
- Composer 2
- Symfony CLI
- MySQL (можна з Laragon)
- Python 3

> У методичних матеріалах є команда для Symfony 8.1, але вона потребує PHP 8.4. Цей проєкт використовує Symfony 7.4 LTS і сумісний із PHP 8.3.

## Запуск на Windows (PowerShell)

1. Запустіть Laragon та увімкніть MySQL.
2. У корені проєкту встановіть залежності:

   ```powershell
   composer install
   ```

3. Перевірте `.env`. Типові налаштування Laragon: користувач `root`, порожній пароль, сервер `127.0.0.1:3306`. За потреби створіть файл `.env.local` і перевизначте `DATABASE_URL`. Не додавайте `.env.local` у Git.
4. Створіть базу даних:

   ```powershell
   php bin/console doctrine:database:create
   ```

5. Застосуйте міграції:

   ```powershell
   php bin/console doctrine:migrations:migrate
   ```

6. Додайте демонстраційні фільми та жанри:

   ```powershell
   php bin/console app:load-demo-data
   ```

7. Створіть адміністратора (email і пароль вводяться інтерактивно; пароль не записується в репозиторій):

   ```powershell
   php bin/console app:create-admin
   ```

8. Запустіть вебсервер:

   ```powershell
   symfony serve
   ```

   Відкрийте адресу, яку покаже Symfony CLI (зазвичай `https://127.0.0.1:8000` або `http://127.0.0.1:8000`).

## Сторінки

- `/` — каталог фільмів
- `/film/1` — сторінка окремого фільму
- `/genre/1` — фільми вибраного жанру
- `/login` — вхід адміністратора
- `/admin` — адмін-панель (потрібна роль `ROLE_ADMIN`)

## JSON API

- `GET /api/films` — усі фільми
- `GET /api/films/1` — один фільм
- для невідомого ID повертається HTTP 404 та JSON з полем `error`

## Python-клієнт

У другому вікні PowerShell, у корені проєкту:

```powershell
python -m pip install -r client/requirements.txt
python client/client.py
```

Якщо Symfony запущено не на порту 8000, змініть `BASE_URL` у `client/client.py`.

## Сутності та зв'язки

- `Genre` — жанр фільму.
- `Film` — фільм.
- Один `Genre` має багато `Film` (`OneToMany`), а кожен `Film` належить одному `Genre` (`ManyToOne`).
- `User` — користувач адмін-панелі.

Таблиці створюються Doctrine migrations. Ручний SQL для створення таблиць не потрібен.

## Git

Не комітьте `.env.local`, `vendor/`, паролі та локальні файли бази даних. У репозиторій мають потрапити вихідний код, `composer.json`, `composer.lock`, міграції, клієнт та README.
