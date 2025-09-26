# Projekt - Uruchomienie lokalne

## Spis treści
- [Wymagania wstępne](#wymagania-wstępne)
- [Konfiguracja lokalna](#konfiguracja-lokalna)
    - [1. Konfiguracja kontenerów Docker](#1-konfiguracja-kontenerów-docker)
    - [2. Konfiguracja aplikacji](#2-konfiguracja-aplikacji)
    - [3. Uruchomienie projektu](#3-uruchomienie-projektu)
    - [4. Załadowanie danych testowych (fixtures)](#4-załadowanie-danych-testowych-fixtures)
    - [5. Generowanie warningów](#5-generowanie-warningów)
- [Architektura i decyzje projektowe](#decyzje-projektowe)
- [Założenia i uproszczenia](#założenia-i-uproszczenia)
---

## Wymagania wstępne
- PHP 8.4
- Composer
- MariaDB 12.0
- Docker
- Docker compose
- Dostęp do branchy: `main` i `feature/warnings`

---
## Konfiguracja lokalna

### 1. Konfiguracja kontenerów docker
1.  Skopiuj plik `.env.example` znajdujący się w folderze `docker` do `.env.local` 
2.  Ustaw w `.env.local` następujące wartości:
    - `PROJECT_NAME` - Nazwa twojego projektu
    - `DB_CONTAINER_NAME` - Nazwa kontenera bazy danych
    - `DB_NAME` - Nazwa bazy danych
    - `DB_USER` - Użytkownik bazy danych
    - `DB_PASSWORD` - Hasło użytkownika
    - `DB_ROOT_PASSWORD` - Hasło administratora bazy
    - `PHP_CONTAINER_NAME` - nazwa kontenera PHP
### 2. Konfiguracja aplikacji
1. Skopiuj plik `.env.example` znajdujący się w folderze `app` do `.env.`
2. Ustaw w `.env` następujące wartości:
    - `APP_ENV` - środowisko aplikacji (np. dev)
    - `APP_SECRET` - sekret aplikacji
    - `DATABASE_URL` - adres bazy danych
    - `DEFAULT_URI` - można pozostawić wartość domyślną
### 3. Uruchomienie projektu
1. Zainicjalizuj środowisko i uruchom kontenery: `make init`
2. Wykonaj migracje bazy danych: `make migrate`
### 4. Załadowanie danych testowych (fixtures) 
> (Uwaga: Załaduj fixtures na branchu feature/warnings.)

Istnieją dwa sposoby na wgranie danych:
1. Załadowanie danych startowych (bootstrap) - Nie usuwa całej bazy, przydatne do dodania danych testowych - ```make bootstrap-fixtures```
2. Reset bazy danych i pełne załadowanie danych startowych - Usuwa całą bazę, tworzy ją od nowa, wykonuje wszystkie migracje i ładuje dane startowe: - `make reset-fixtures`

### 5. Generowanie warningów
> (Uwaga: Generuj warning na branchu feature/warnings.)

Po załadowaniu fixtures lub wykonaniu migracji możesz wygenerować wszystkie warningi w systemie:
1. `make warnings-generate` -  Komenda uruchamia wewnętrzną komendę Symfony: `app:warnings:generate`

---
## Architektura i decyzje projektowe

Projekt opiera się na DDD (Domain-Driven Design) z wyraźnym podziałem na warstwy:

* Domain – zawiera encje (Warning, Budget, Contractor, Invoice), value objecty (Money) i interfejsy repozytoriów. Logika biznesowa jest tu zamknięta i niezależna od frameworka.
* Application – serwisy aplikacyjne (WarningService, WarningSynchronizer), DTO (WarningReport, WarningSyncContext) do koordynowania logiki domenowej.
* Infrastructure – implementacje repozytoriów Doctrine, integracja z bazą oraz komendę CLI symfony.

### Decyzje projektowe:
* Warningi są soft-deletowalne (markAsDeleted() aktualizuje deletedAt i updatedAt). Dla potrzeb projektu zaimplementowano własną wersję; w produkcji można by użyć istniejącej biblioteki do soft delete.
* Synchronizacja warningów odbywa się w serwisie WarningSynchronizer, który generuje raport z dodanych, zachowanych i zamkniętych warningów.
* Powtarzalne pola w encjach (created_at, deleted_at, updated_at) można by wyciągnąć do traitów, aby zmniejszyć powtarzalność kodu (zasada DRY).
* ValueObject Money zapewnia poprawne operacje na kwotach oraz kompatybilność z PHPStan, co zmniejsza ryzyko błędów przy obliczeniach finansowych.
* Komendy i serwisy korzystają z interfejsów (np. WarningRepositoryInterface), co ułatwia testowanie i wymianę implementacji repozytoriów.


## Założenia i uproszczenia
* Użyto uproszczonych danych startowych (bootstrap fixtures). W przyszłości można by użyć biblioteki Faker do generowania większej ilości testowych danych.
* Encje mają minimalną logikę dla potrzeb zadania. Skupiono się głównie na zachowaniu spójności i typizacji danych.
* Synchronizacja warningów zakłada, że wszystkie obiekty implementują interfejs `IdentifiableInterface` (posiadają metodę `getId()`).
* W przypadku wystawiania API można by w encjach `(Budget, Contractor)` użyć `UUID` zamiast prostego `ID`, aby utrudnić zgadywanie identyfikatorów.
* W projekcie przyjęto prosty system raportowania warningów zamiast pełnego workflow (np. powiadomień e-mail), co ułatwia testowanie i implementację MVP.
* Wszystkie daty używają DateTimeImmutable dla bezpieczeństwa i przewidywalności zachowania w czasie.
* Kod jest zgodny ze standardem PSR-12 oraz poddany analizie statycznej przez PHPStan, co poprawia bezpieczeństwo typów i jakość kodu.