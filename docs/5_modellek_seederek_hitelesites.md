Fogalmak:
- modell: adatbázis rekordjait és kapcsolatait képviseli a php kódban
- seeder: példaadatokat hoz létre
- auth és sanctum: regisztráció, bejelentkezés és token-hitelesítés
- middleware: a http kérést ellenőrzi, mielőtt az eljutna a controllerhez
- policy: egy modellhez tartozó jogosultsági szabályokat határoz meg
- controller: feldolgozza a kérést és választ ad
- route: az URL és a http metódust a controller-művelethez rendeli

A modell felépítése:
- use-ok
- fillable: azok a mezők, amelyeket az adatfelvétel során mi akarunk módosítani
- hidden: azok a mezők, amelyeket a rest api által készített json-ben nem akarunk visszaadni
- cast-olások: az adott mezőhöz forduláskor mindig végrehajtandó típusmódosítások
- kapcsolatok: egy a többhöz -> HasMany, BelongsTo

<modellek helye ide>

Seederelés/seederek:
- én állítom elő a mező értékeket, nem pedig magától
- factory: nem én állítom elő, hanem valami gyár, és ez megy bele majd az adatbázisba
- seederelés: 2 opció - amikor én töltöm fel, és amikor meghívom a factory-t

Seeder létrehozása:
`php artisan make:seeder UserSeeder`
`php artisan make:seeder TodoSeeder`

UserSeeder elkészítése:
`User::create([])`
- az asszociatív tömbben a feltöltendő mezőket mint kulcsokat, és azok értékeit adjuk meg

TodoSeeder elkészítése:

DatabaseSeeder beállítása:
```
$this->call([
    UserSeeder::class, 
    TodoSeeder::class
]);
```

Seederek meghívása:
`php artisan db:seed`

Seeder ellenőrzése:
- adminerben

Migráció és seedelés újrafuttatása:
`php artisan migrate:fresh --seed`