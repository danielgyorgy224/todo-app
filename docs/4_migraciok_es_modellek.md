Migráció: adatbázis-szerkezet létrehozása

Új migráció létrehozása:
`php artisan make:migration add_role_to_users_table --table=users`

`<migrációs fájl tartalma ide>`

Modell létrehozása:
`php artisan make:model Todo -m`

View létrehozása:
`php artisan make:migration create_admin_todos_view`

Migrációk ellenőrzése:
`php artisan migrate:status`