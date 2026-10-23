# CLAUDE.md

Ten plik zawiera wskazówki dla Claude Code przy pracy z tym repozytorium.

## Projekt

**Portal Samorządowca SSPK**: aplikacja webowa dla Samorządu Studenckiego Politechniki Krakowskiej (kalendarz, rezerwacje sal, głosowania, dokumenty). Projekt zaliczeniowy z przedmiotu WDPAI. Pisany w czystym PHP 8.3 bez frameworka, z własnym mini-MVC. UI, treści i komentarze są po polsku.

## Uruchamianie

```bash
docker compose up --build -d                    # cały stack
docker compose exec php composer dump-autoload  # po dodaniu nowej klasy lub przestrzeni nazw
docker compose logs -f php server               # logi
```

| Usługa | Adres (domyślnie) | Uwagi |
|---|---|---|
| Aplikacja (nginx) | http://localhost:8080 | `APP_PORT` |
| PostgreSQL 16 | localhost:5433 | `POSTGRES_PORT`, `POSTGRES_DB`, `POSTGRES_USER`, `POSTGRES_PASSWORD` |
| pgAdmin | http://localhost:5050 | `PGADMIN_DEFAULT_EMAIL`, `PGADMIN_DEFAULT_PASSWORD` |
| Mailpit | http://localhost:8025 | podgląd wysyłanych maili |

Zmienne środowiskowe są w `.env` (nie trafia do gita). Projekt nie ma testów, lintera ani kroku budowania frontendu.

## Architektura

```
Żądanie → nginx (root: public/) → plik statyczny, jeśli istnieje
                                 → w przeciwnym razie public/index.php (front controller)
          → App\Routing::dispatch() → Controller::action(...$params)
          → AppController::render('nazwa') → public/views/nazwa.html.php
```

- **`public/index.php`**: front controller. Tu są **rejestrowane wszystkie trasy** (`$routing->get()` i `->post()`). Gdy żadna trasa nie pasuje, zwraca 404 i wywołuje `DefaultController::notFound()`.
- **`src/Routing.php`** (`App\Routing`): router oparty na wyrażeniach regularnych. Segment `{id}` dopasowuje **tylko cyfry** i trafia do akcji jako nazwany argument rzutowany na `int`. Kontroler musi dziedziczyć po `AppController`.
- **`src/controllers/`** (`App\Controllers\*`): kontrolery są `final`, dziedziczą po abstrakcyjnym `AppController`. Akcja wywołuje `$this->render('widok', ['pageTitle' => ...])`.
- **`AppController::render()`**: ładuje `public/views/{template}.html.php`, wypakowuje zmienne przez `extract()` i robi `require` szablonu.
- **Autoload**: PSR-4 przez Composer (`App\` → `src/`, `App\Controllers\` → `src/controllers/`). Katalog `vendor/` jest w `.gitignore`.
- **Baza danych**: kontener Postgresa działa, ale **w kodzie nie ma jeszcze warstwy dostępu do danych** (brak PDO, repozytoriów i modeli). Skrypty `*.sql` w `docker/db/` wykonają się przy pierwszej inicjalizacji bazy (montowane do `docker-entrypoint-initdb.d`).

## Widoki i frontend

W `public/views/` są dwa rodzaje plików:

- **`*.html.php`**: prawdziwe szablony renderowane przez kontrolery (`login`, `dashboard`, `not-found`). Wartości dynamiczne zawsze przepuszczaj przez `htmlspecialchars()`.
- **`*.html`**: statyczne makiety UI (`login`, `dashboard`, `admin`, `reservations`, `voting`). Linkują do siebie nawzajem (`href="dashboard.html"`). Służą jako źródło wzorca przy przenoszeniu ekranu do szablonu `.html.php` z kontrolerem i trasą.

CSS jest w `public/css/`:
- `tokens.css`: design tokens (zmienne CSS na `:root`: kolory, typografia Geist/Geist Mono, promienie) oraz reset. Nowe style mają korzystać z tych tokenów zamiast wpisanych na sztywno wartości.
- `login.css`: style ekranu logowania w konwencji BEM (`auth__brand`, `field__label`, `btn--primary`).

Znane braki (makiety się do nich odwołują, ale pliki nie istnieją): `public/js/` (`theme-init.js`, `ui.js`, skrypty stron), `public/assets/img/` (logo), `css/app.css` i CSS pozostałych ekranów. Ścieżki do zasobów są **względne** (`css/...`), więc przy trasach zagnieżdżonych (np. `/users/5`) trzeba przejść na ścieżki absolutne (`/css/...`).

## Dodawanie nowej strony

1. Kontroler w `src/controllers/` (`namespace App\Controllers;`, `final class XController extends AppController`).
2. Szablon `public/views/x.html.php` (bazuj na odpowiedniej makiecie `.html`).
3. Trasa w `public/index.php`.
4. Formularze: dodaj trasę `post()`. Formularz logowania wciąż wskazuje na `action="dashboard.html"` metodą GET i trzeba to podmienić przy implementacji uwierzytelniania.

## Konwencje

- Każdy plik PHP zaczyna się od `declare(strict_types=1);`, używamy typowanych sygnatur i klas `final`.
- Commity w stylu Conventional Commits po angielsku (`feat: ...`). Małe, logiczne commity, osobny branch dla każdej funkcji.
- Sekrety trzymamy wyłącznie w `.env`.
