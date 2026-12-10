# Modellek, seederek és hitelesítés

Fogalmak:
- modell: adatbázis rekordjait és kapcsolatait képviseli a php kódban
- seeder: példaadatokat hoz létre
- auth és sanctum: regisztráció, bejelentkezés és token-hitelesítés
- middleware: a http kérést ellenőrzi, mielőtt az eljutna a controllerhez
- policy: egy modellhez tartozó jogosultsági szabályokat határoz meg
- controller: feldolgozza a kérést és választ ad
- route: az URL és a http metódust a controller-művelethez rendeli

## 1. Modellek
A modell felépítése:
- use-ok
- fillable: azok a mezők, amelyeket az adatfelvétel során mi akarunk módosítani
- hidden: azok a mezők, amelyeket a rest api által készített json-ben nem akarunk visszaadni
- cast-olások: az adott mezőhöz forduláskor mindig végrehajtandó típusmódosítások
- kapcsolatok: egy a többhöz -> HasMany, BelongsTo

<modellek helye ide>

## 2. Seederek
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
```
DB::transaction(function () {
    $admin = User::where('email', 'admin@example.com')->firstOrFail();
    $user = User::where('email', 'jeno@example.com')->firstOrFail();

    Todo::firstOrCreate([
        'user_id' => $user->id,
        'title' => 'Nagy-Magyarország visszaállítása',
        'description' => 'hosszú terv'
    ]);

    Todo::create([
        'user_id' => $admin->id,
        'title' => 'Backend felállítása',
        'completed' => true
    ]);
});
```
- DB::transaction -> atomizálás, vagy az egész lefut vagy semmi (enélkül is működne)
- firstOrFail -> megkeresi az első illeszkedő rekordot vagy hibát ad
- firstOrCreate -> megkeresi a kapcsolt rekordot, csak utána hozza létre az új elemet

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
- adminerben (jelenleg localhost:8081)

Migráció és seedelés újrafuttatása:
`php artisan migrate:fresh --seed`

## 3. Middleware és policy
Middleware:
- útvonalat védi, az auth:sanctum-mal hitelesíti
- pl. az adott felhasználó elérheti-e a végpontot

Policy:
- az adott modellen végzett műveletet ellenőrzi, hogy pl. törölhet-e feladatot

Példák:
- token nélkül valaki feladatot törölne: middleware
- normál user más feladatát törölné: policy
- az admin más feladatát törölné: policy
- normál user az admin felhasználólistát kérné: middleware

Middleware létrehozása:
`php artisan make:middleware EnsureAdmin`

Middleware tartalma:
```
public function handle(Request $request, Closure $next): Response
{
    if (!$request->user() || !$request->user()->isAdmin()) {
        return response()->json(['message' => 'Ehhez a művelethez admin jogok kellenek twin'], 403);
    }
    return $next($request);
}
```

Policy létrehozása:
`php artisan make:policy TodoPolicy --model=Todo`

Policy tartalma:
```
public function before(User $user, string $ability): ?bool
{
    if ($user->isAdmin()) {
        return true;
    }

    return null;
}

public function view(User $user, Todo $todo): bool
{
    return $user->id === $todo->user_id;
}

public function update(User $user, Todo $todo): bool
{
    return $user->id === $todo->user_id;
}

public function delete(User $user, Todo $todo): bool
{
    return $user->id === $todo->user_id;
}
```

backend\bootstrap\App.php konfigurálása (middleware alias és json hibák):
```
return Application::configure(basePath: dirname(__DIR__))
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'admin' => \App\Http\Middleware\EnsureAdmin::class,
    ]);
})
->withExceptions(function (Exceptions $exceptions): void {
    $exceptions->shouldRenderJsonWhen(
        fn ($request, $exceptions) => 
            $request->is('api/*') || $request->expectsJson()
    );
})->create();
```

## 4. Controllerek
Controller létrehozása:
- `php artisan make:controller Api/UserController --api`
- `php artisan make:controller Api/AuthController`