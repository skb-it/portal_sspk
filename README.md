# Portal Samorządowca SSPK

Aplikacja webowa wspierająca organizację i zarządzanie pracą Samorządu Studenckiego Politechniki Krakowskiej.


## Tech stack

| Warstwa | Technologie |
|---|---|
| Backend | PHP 8.3 |
| Serwer HTTP | Nginx |
| Konteneryzacja | Docker Compose |

## Szybki start

```bash
git clone https://github.com/skb-it/portal_sspk.git
cd portal_sspk
docker compose up --build -d
```

Aplikacja: http://localhost:8080

## Głosowania

Na istniejącej bazie z wcześniejszymi migracjami dodaj tabele głosowań. Nowa baza tworzy je automatycznie.

```bash
docker compose exec -T db psql -U docker -d db -v ON_ERROR_STOP=1 -1 -f /docker-entrypoint-initdb.d/07-voting.sql
```

W zakładce [Głosowania](http://localhost:8080/voting) przewodniczący podaje tytuł, opcjonalny opis i czas głosowania w minutach. Jednocześnie może trwać jedno głosowanie. Prowadzący dołącza automatycznie i przekazuje uczestnikom sześciocyfrowy kod. Można go wpisać na dashboardzie lub w zakładce Głosowania.

- Uprawnione są konta istniejące w chwili otwarcia. Każdy może zagłosować raz.
- Obecność oznacza dołączenie do sali. Wskaźnik kworum informuje, czy dołączyła ponad połowa uprawnionych. Nie blokuje głosowania.
- Aplikacja zlicza wybory zbiorczo. Przy koncie przechowuje tylko informację o dołączeniu i oddaniu głosu oraz termin kolejnej próby wpisania kodu.
- Po upływie czasu lub zamknięciu sali przez prowadzącego wyniki trafiają do archiwum dostępnego dla zalogowanych.

Test repozytorium działa w osobnym schemacie PostgreSQL i wycofuje transakcję po zakończeniu.

```bash
docker compose exec -T php php tests/voting.php
```

## Struktura projektu



## Zasady developmentu

- Branch dla każdej funkcji.
- Małe, logiczne commity.
- Sekrety wyłącznie w .env.

## Autorzy

- Szymon Skibiński
