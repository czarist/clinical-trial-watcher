<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Study translation
|--------------------------------------------------------------------------
|
| Registry text is translated into the reader's language only when someone asks, by a
| LibreTranslate server (open source, free, self-hosted: the `translator` Docker service).
| Translations are stored and shared by every reader of the same language; the original text
| stays one click away. Only public registry text is sent, never user data.
|
*/

return [
    'enabled' => (bool) env('TRANSLATION_ENABLED', false),

    // LibreTranslate base URL; the Docker service answers at http://translator:5000.
    'url' => env('TRANSLATION_URL', 'http://translator:5000'),

    // Only needed when the LibreTranslate server requires keys (LT_API_KEYS).
    'api_key' => env('TRANSLATION_API_KEY'),

    'timeout' => (int) env('TRANSLATION_TIMEOUT', 120),

    // Text sent for one study, in characters; longer eligibility criteria are cut there.
    'max_chars' => (int) env('TRANSLATION_MAX_CHARS', 20000),

    // New translations one user may ask for per hour (a stored one costs nothing).
    'per_user_per_hour' => (int) env('TRANSLATION_PER_USER_PER_HOUR', 30),
];
