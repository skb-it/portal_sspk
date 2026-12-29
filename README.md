# Portal Samorządowca SSPK

Portal Samorządu Studenckiego Politechniki Krakowskiej służy do planowania wydarzeń, rezerwowania sal i prowadzenia głosowań podczas posiedzeń.

## Funkcje i uprawnienia

| Moduł | Co można zrobić po zalogowaniu |
|---|---|
| [Dashboard](http://localhost:8080/dashboard) | Sprawdzić trzy najbliższe wydarzenia i dołączyć do trwającego głosowania. |
| [Kalendarz](http://localhost:8080/calendar) | Przeglądać wydarzenia w widoku miesięcznym. Przewodniczący może dodawać wydarzenia, a autor lub administrator może je usuwać. |
| [Rezerwacje sal](http://localhost:8080/reservations) | Sprawdzić tygodniowy harmonogram, zarezerwować salę i anulować własną rezerwację. Administrator może anulować każdą rezerwację. |
| [Głosowania](http://localhost:8080/voting) | Dołączyć do sali kodem, oddać głos i sprawdzić wyniki w archiwum. Przewodniczący może otworzyć głosowanie i zakończyć je przed czasem. |

Rezerwacje obejmują jeden dzień w godzinach 08:00–20:00, z dokładnością do 30 minut. Aplikacja sprawdza pojemność sali, a PostgreSQL blokuje nakładające się rezerwacje tej samej sali.

## Uruchomienie lokalne

Potrzebujesz Gita i Dockera z poleceniem `docker compose`. PHP, Composer i PostgreSQL działają w kontenerach.

```bash
git clone https://github.com/skb-it/portal_sspk.git
cd portal_sspk
```

Jeśli bieżąca gałąź nie zawiera jeszcze modułu głosowań, przełącz się na `feat/voting` poleceniem `git switch feat/voting`. Następnie uruchom usługi i wygeneruj plik `vendor/autoload.php`, którego wymaga [punkt wejścia aplikacji](public/index.php).

```bash
docker compose up --build -d
docker compose exec -T php composer dump-autoload
docker compose ps
```

Gdy usługa `db` ma status `healthy`, otwórz [stronę logowania](http://localhost:8080/login). Jeśli korzystasz ze starszej bazy, najpierw [uzupełnij brakujące migracje](#aktualizacja-istniejącej-bazy).

### Pierwsze logowanie

Nowa baza zawiera konto `admin@sspk.pk.edu.pl` z uprawnieniami administratora i przewodniczącego. [Skrypt inicjalizacyjny](src/database/02-seed-users.sql) zawiera wyłącznie skrót hasła. Jeśli nie znasz hasła, możesz utworzyć osobne konto do testów lokalnych.

<details>
<summary>Jak utworzyć lokalne konto przewodniczącego</summary>

W katalogu projektu wygeneruj losowe hasło i jego skrót.

```bash
docker compose exec -T php php -r '$p = bin2hex(random_bytes(16)); echo $p, PHP_EOL, password_hash($p, PASSWORD_DEFAULT), PHP_EOL;'
```

Pierwszy wiersz to hasło do logowania. Drugi to skrót, który zapiszesz w bazie. Uruchom konsolę PostgreSQL.

```bash
docker compose exec db psql -U docker -d db
```

W konsoli zastąp `WKLEJ_SKROT` całym drugim wierszem, zachowując apostrofy.

```sql
INSERT INTO users (email, password_hash, is_chairperson)
VALUES ('przewodniczacy@example.test', 'WKLEJ_SKROT', TRUE);
```

Zamknij konsolę poleceniem `\q`. Zaloguj się adresem `przewodniczacy@example.test` i hasłem z pierwszego wiersza. Aby przetestować dołączanie kodem, utwórz drugie konto z innym adresem, osobnym hasłem i wartością `FALSE` w kolumnie `is_chairperson`.

</details>

### Usługi i porty

Domyślne porty możesz zmienić w pliku `.env` obok [docker-compose.yml](docker-compose.yml). Po zmianie uruchom ponownie `docker compose up -d`.

| Usługa | Domyślny adres | Zmienna |
|---|---|---|
| Portal przez Nginx | [localhost:8080](http://localhost:8080) | `APP_PORT` |
| PostgreSQL 17 | `localhost:5432` | `POSTGRES_PORT` |
| pgAdmin | [localhost:5050](http://localhost:5050) | `PGADMIN_PORT` |
| Mailpit | [localhost:8025](http://localhost:8025) | `MAILPIT_PORT` |

W pgAdmin połącz się z hostem `db` na porcie `5432`. Nazwa bazy to `db`, a użytkownik to `docker`. Zmiana `POSTGRES_PORT` dotyczy połączeń z komputera hosta. Parametry połączenia aplikacji z bazą znajdują się w [config.php](config.php).

## Aktualizacja istniejącej bazy

PostgreSQL wykonuje [skrypty SQL](src/database) w kolejności numerów przy pierwszej inicjalizacji pustego wolumenu `postgres_data`. Ponowne uruchomienie kontenerów zachowuje dane i nie wykonuje nowych skryptów.

Na istniejącej bazie uruchom tylko brakujące skrypty w kolejności numerów. Jeśli masz już moduł rezerwacji i skrypty `01`–`06`, wystarczy dodać tabele głosowań.

```bash
docker compose exec -T db psql -U docker -d db -v ON_ERROR_STOP=1 -1 -f /docker-entrypoint-initdb.d/07-voting.sql
```

Jeśli baza jest starsza, wykonaj to samo polecenie dla każdego brakującego pliku, zmieniając nazwę po `-f`. Nie uruchamiaj ponownie skryptów `02` i `03` na bazie z danymi startowymi. Pierwszy próbuje ponownie dodać konto, a drugi powiela przykładowe wydarzenia.

## Przebieg głosowania

1. Przewodniczący wpisuje tytuł uchwały, opcjonalny opis i czas od 1 do 1440 minut. Jednocześnie może trwać jedno głosowanie.
2. Prowadzący dołącza automatycznie i przekazuje uczestnikom sześciocyfrowy kod. Uczestnicy wpisują kod na dashboardzie lub w zakładce **Głosowania**.
3. Każdy uczestnik może raz wybrać **Za**, **Przeciw** lub **Wstrzymuję się**. Po zatwierdzeniu głosu nie można go zmienić.
4. Po upływie czasu lub zamknięciu sali przez prowadzącego wyniki pojawiają się w sali i w archiwum dostępnym dla zalogowanych.

**Kworum** jest osiągnięte, gdy do sali dołączy ponad połowa uprawnionych. Głosować mogą tylko osoby, które miały konto w chwili otwarcia głosowania. Brak kworum nie blokuje oddawania głosów.

**Tajność głosowania** polega na zliczaniu wyborów w zbiorczych licznikach. Przy koncie aplikacja zapisuje informację o dołączeniu, oddaniu głosu i terminie kolejnej próby wpisania kodu. W trakcie głosowania uczestnicy widzą frekwencję i łączną liczbę głosów.

## Testy i diagnostyka

[Test repozytorium głosowań](tests/voting.php) sprawdza m.in. dostęp do sali, jednokrotność głosu i publikację wyników. Tworzy osobny schemat PostgreSQL i wycofuje transakcję po zakończeniu.

```bash
docker compose exec -T php php tests/voting.php
```

| Zadanie | Polecenie |
|---|---|
| Podgląd logów aplikacji i bazy | `docker compose logs -f server php db` |
| Zatrzymanie usług z zachowaniem danych | `docker compose down` |
| Ponowne uruchomienie | `docker compose up -d` |

## Struktura projektu

Aplikacja korzysta z PHP 8.3, PDO i własnej implementacji MVC. Nginx kieruje żądania do `public/index.php`, a router wybiera akcję kontrolera. Composer ładuje klasy zgodnie z PSR-4. Widoki PHP korzystają z CSS i JavaScriptu bez osobnego etapu budowania frontendu.

```text
docker/            Konfiguracja kontenerów
public/
  index.php        Rejestracja tras i kontrolerów
  views/           Szablony, układy stron i wspólne fragmenty
  css/             Style i zmienne motywów
  js/              Obsługa interfejsu
src/
  Routing.php      Dopasowanie żądań do tras
  Database.php     Połączenie z PostgreSQL
  controllers/     Obsługa żądań, uprawnień i formularzy
  models/          Modele użytkownika i wydarzenia
  repository/      Zapytania do bazy danych
  database/        Skrypty SQL i dane startowe
tests/             Testy integracyjne
```

## Zasady pracy

- Dla każdej funkcji utwórz osobną gałąź.
- Dziel zmiany na małe, logiczne commity zgodne z Conventional Commits.
- Sekrety przechowuj w lokalnym pliku `.env`. Nie dodawaj go do repozytorium.

## Autor

Szymon Skibiński
