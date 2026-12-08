# mypassport dla Laravel

## Instalacja

Wymaga PHP 8.4 lub nowszego oraz Laravel 12 lub 13.

```sh
composer require besmartand-pro/mypassport.network-laravel:^0.1
```

## Konfiguracja

Ustaw `MYPASSPORT_CLIENT_ID`, `MYPASSPORT_CLIENT_SECRET` i `MYPASSPORT_REDIRECT_URI` w środowisku aplikacji. Domyślna wartość `MYPASSPORT_ISSUER` to `https://mypassport.network`.

Jeśli chcesz edytować `config/mypassport.php`, opublikuj konfigurację poleceniem `php artisan vendor:publish --tag=mypassport-config`.

## Logowanie

Dodaj trasę logowania i callback do grupy `web`. Wstrzyknij `BeSmartAndPro\MyPassport\MyPassportClient` do kontrolera.

W trasie logowania zapisz sesję autoryzacji przed przekierowaniem użytkownika.

```php
$authorization = $passport->begin(['given_name', 'addresses:read']);
$request->session()->put('mypassport.authorization', $authorization);
return redirect()->away($authorization->getUrl());
```

W callbacku pobierz i usuń sesję autoryzacji przy pomocy `pull()`.

```php
use BeSmartAndPro\MyPassport\AuthorizationSession;

$authorization = $request->session()->pull('mypassport.authorization');
abort_unless($authorization instanceof AuthorizationSession, 400);
abort_if($request->query->has('error'), 400);
$result = $passport->complete($authorization, $request->query('code', ''), $request->query('state', ''));
// Powiąż lokalne konto po issuer + subject i wykonaj Auth::login($user).
// Nie łącz automatycznie kont po e-mailu.
$request->session()->regenerate();
return redirect('/konto');
```

Konfiguracja sesji powinna używać `HttpOnly`, `Secure` i `SameSite=Lax`. Sekret klienta i tokeny przechowuj na serwerze.

## Przycisk logowania

Uruchom `php artisan vendor:publish --tag=mypassport-assets`. W przykładzie `mypassport.login` to nazwa trasy rozpoczynającej logowanie.

```blade
<link rel="stylesheet" href="{{ asset('vendor/mypassport/sign-in.css') }}">
@include('mypassport::sign-in', [
    'loginUrl' => route('mypassport.login'),
    'iconOnly' => true,
    'dark' => false,
    'fullWidth' => false,
])
```

## Język przycisku

Etykiety przycisku są dostępne w 41 językach. Widok `mypassport::sign-in` używa języka Laravel albo parametru `locale`; można podać własny `label`. Regionalne kody są normalizowane; nieznany kod etykiety używa angielskiego.

## Edytor adresu

`addresses:write` pozwala otworzyć edytor mypassport przez `POST /api/widget-sessions`. Nie umożliwia bezpośredniego zapisu adresu przez REST ani GraphQL. Użytkownik zapisuje zmiany w oknie mypassport; odczyt wyniku wymaga osobnego `addresses:read`.
