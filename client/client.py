"""Консольний клієнт Filmoteca: читає каталог із JSON API Symfony."""
import sys
import requests

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")

BASE_URL = "http://127.0.0.1:8000/api/films"


def get_json(url):
    response = requests.get(url, timeout=8)
    try:
        data = response.json()
    except ValueError:
        print(f"Сервер повернув не JSON (HTTP {response.status_code}).")
        return None
    if not response.ok:
        print(f"Помилка HTTP {response.status_code}: {data.get('error', 'невідома помилка')}")
        return None
    return data


def main():
    films = get_json(BASE_URL)
    if films is None:
        return

    print("\n" + "=" * 54)
    print("                 FILMOTECA")
    print("=" * 54)
    for film in films:
        print(f"{film['id']:>2}. {film['title']} ({film['year']}) — {film['genre']}")

    while True:
        choice = input("\nВведіть ID фільму (0 — вихід): ").strip()
        if choice in ("", "0"):
            break
        if not choice.isdecimal():
            print("Введіть числовий ID.")
            continue
        film = get_json(f"{BASE_URL}/{choice}")
        if film:
            print("\n" + "-" * 42)
            print(f"Назва:       {film['title']}")
            print(f"Режисер:     {film['director']}")
            print(f"Рік:         {film['year']}")
            print(f"Жанр:        {film['genre']}")
            print(f"Рейтинг:     {film['rating'] or 'не вказано'}")
            print(f"Доступний:   {'так' if film['available'] else 'ні'}")
            print(f"Опис:        {film['description'] or 'немає'}")
            print("-" * 42)


if __name__ == "__main__":
    try:
        main()
    except requests.ConnectionError:
        print("Не вдалося підключитися. Спочатку запустіть Symfony-сервер.")
    except requests.Timeout:
        print("Час очікування відповіді сервера вичерпано.")
    except KeyboardInterrupt:
        print("\nРоботу клієнта завершено.")
