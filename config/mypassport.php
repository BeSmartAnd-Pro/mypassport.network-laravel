<?php

declare(strict_types=1);

return [
    'issuer' => env('MYPASSPORT_ISSUER', 'https://mypassport.network'),
    'client_id' => env('MYPASSPORT_CLIENT_ID'),
    'client_secret' => env('MYPASSPORT_CLIENT_SECRET'),
    'redirect_uri' => env('MYPASSPORT_REDIRECT_URI'),
];
