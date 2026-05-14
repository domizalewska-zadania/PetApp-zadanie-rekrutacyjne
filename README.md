# PetApp

Lekka warstwa Laravel API, która proxy-uje wybrane endpointy publicznego
[Swagger Petstore API](https://petstore.swagger.io/) i wystawia je pod
spójnym, zwalidowanym interfejsem REST.

Projekt **nie** trzyma żadnych pet-ów lokalnie — każde wywołanie jest
przekazywane do upstream Petstore. Lokalnie pilnujemy tylko walidacji
wejścia, mapowania błędów i konwersji statusów HTTP.

---

## Stack

- **PHP** 8.3+
- **Laravel** 13.x
- **PHPUnit** 12.x
- **SQLite** (in-memory dla testów; lokalnie nieużywane przez kod aplikacji)

## Wymagania

- PHP >= 8.3 z rozszerzeniami: `mbstring`, `openssl`, `pdo_sqlite`, `curl`
- Composer 2.x

## Uruchomienie lokalne

```bash
# 1. Zależności
composer install

# 2. Plik .env
cp .env.example .env
php artisan key:generate

# 3. Serwer dev
php artisan serve
```

Aplikacja startuje na `http://127.0.0.1:8000`.

### Konfiguracja

Jedyna zmienna którą trzeba ustawić w `.env`:

| Zmienna   | Opis                                              | Domyślna wartość                       |
|-----------|---------------------------------------------------|----------------------------------------|
| `PET_APP` | Base URL upstream Petstore API (bez końcowego `/`)| `https://petstore.swagger.io/v2`       |

Dostępna w kodzie przez `config('pet-app.base_url')`.

---

## Endpointy

Wszystkie route'y żyją pod prefiksem `/api` (Laravel `api` middleware group —
brak CSRF, brak sesji).

| Metoda    | URL                                  | Opis                       |
|-----------|--------------------------------------|----------------------------|
| `POST`    | `/api/pets`                          | Tworzy nowego zwierzę      |
| `GET`     | `/api/pets/{id}`                     | Pobiera zwierzę po ID      |
| `PUT`     | `/api/pets/{id}`                     | Aktualizuje zwierzę        |
| `DELETE`  | `/api/pets/{id}`                     | Usuwa zwierzę              |
| `GET`     | `/api/pets/findByStatus/{status}`    | Lista zwierząt po statusie |

`{status}` ograniczone w route'cie do `available`, `pending`, `sold`. Inne
wartości zwracają 404 **bez wywołania upstream API**.

---

## Testy

```bash
php artisan test
```

albo punktowo:

```bash
php artisan test --filter=PetControllerTest
```

Testy:
- pokrywają happy paths, walidację wejścia i propagację błędów upstream.

---

### Decyzje projektowe

**Interface + binding zamiast bezpośredniego `Http::*` w kontrolerze.**
Pozwala (a) podmienić implementację bez ruszania kontrolera, (b) testować
kontroler przez `Http::fake()` na poziomie HTTP, (c) w razie potrzeby
wstrzyknąć w testach mocka serwisu.

**Brak DTO/Resource — surowy JSON z Petstore'a 1:1.**
Świadomie. Aplikacja jest cienkim proxy; mapowanie wprowadziłoby zbędną
warstwę. Jeśli kiedyś klient ma być odporny na zmiany upstream — można
dodać `PetResource` + DTO bez zmiany API.

**`->throw()` w serwisie + globalny exception renderer.**
4xx/5xx z Petstore'a propagują się jako odpowiedni status HTTP do
klienta (z oryginalnym body). `ConnectionException` (Petstore nieosiągalny)
jest mapowany na `502 Bad Gateway`. Logikę widać w `bootstrap/app.php`.

**Constraint statusu w route'cie zamiast FormRequest.**
Jedna linia (`whereIn`) zamiast dodatkowej klasy. Trade-off: nieprawidłowy
status zwraca 404 zamiast 422, ale klient nie generuje niepotrzebnego
ruchu do upstream API.

---

## Struktura odpowiedzi błędu

Błędy upstream są zwracane w spójnym formacie:

```json
{
  "message": "Upstream Petstore API error.",
  "status": 404,
  "body": { "code": 1, "message": "Pet not found" }
}
```

Status HTTP odpowiedzi == status zwrócony przez Petstore. Dla błędów
walidacji wejścia po naszej stronie dostajesz standardową strukturę
Laravela (`422` + `errors`).
