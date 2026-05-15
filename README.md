# Car Service

Laravel - Vue webalkalmazás.

## Futtatás

<u>Docker konténerben:</u> 

    docker compose up --build

<u>Lokálisan:</u>

    composer run dev

__FONTOS:__ lokális futtatás előtt a `.env` fájlban a _DB_DATABASE_ property-t ki kell cserélni.

    DB_CONNECTION=sqlite
    DB_DATABASE=/var/www/database/database.sqlite
    # DB_DATABASE=./database/carservice.sqlite

## Használt verziók

* PHP: 8.5.5
* Laravel: 13
* Vite: 3
* Vue: 3
* SQLite: 3

## Idő ráfordítás

4 óra
