<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default & Fallback Locales
    |--------------------------------------------------------------------------
    |
    | The default locale will be used by the translation system when no locale
    | is explicitly set in the session, cookie, or request.
    |
    */

    'default' => env('ADMIN_LOCALE', 'ru'),

    'fallback' => env('APP_FALLBACK_LOCALE', 'en'),

    /*
    |--------------------------------------------------------------------------
    | Show Flags
    |--------------------------------------------------------------------------
    |
    | Whether to display flags in the language switcher. Defaults to false.
    | When enabled, flags are resolved in this order:
    | 1. The locale's 'flag' value (inline SVG string or filename in flags_path)
    | 2. Auto-detect {country}.svg or {locale}.svg in flags_path
    | 3. Built-in package flag views
    |
    */

    'show_flags' => env('LOCALIZATION_SHOW_FLAGS', true),

    /*
    |--------------------------------------------------------------------------
    | Custom Flags Path
    |--------------------------------------------------------------------------
    |
    | Optional directory path to your own SVG flag files.
    | Can be absolute or relative to base_path() (e.g. 'resources/flags').
    | Files should be named by country or locale code (e.g. us.svg, en.svg).
    | If null, the package falls back to its built-in starter flags.
    |
    */

    'flags_path' => env('LOCALIZATION_FLAGS_PATH', null),

    /*
    |--------------------------------------------------------------------------
    | Supported Locales
    |--------------------------------------------------------------------------
    |
    | List all supported languages for the application. You can add or remove
    | languages here as your business website expands.
    |
    | Each locale can define:
    | - name: English display name
    | - native: Native display name
    | - dir: 'ltr' or 'rtl'
    | - country: Optional country name or code, e.g. 'US' or 'United States'
    | - flag: Optional inline SVG string or filename within flags_path (e.g. 'us.svg')
    |
    */


    'locales' => [
        'ru' => [
            'name' => 'Russian',
            'native' => 'Русский',
            'dir' => 'ltr',
            'country' => 'RU',
            'flag' => null,
        ],

        'ro' => [
            'name' => 'Romanian',
            'native' => 'Română',
            'dir' => 'ltr',
            'country' => 'RO',
            'flag' => null,
        ],

        'en' => [
            'name' => 'English',
            'native' => 'English',
            'dir' => 'ltr',
            'country' => 'GB',
            'flag' => null,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Cookie Settings
    |--------------------------------------------------------------------------
    |
    | Configure the cookie used to persist the user's language preference.
    |
    */

    'cookie' => [
        'name' => 'locale',
        'lifetime' => 60 * 24 * 365,   // 1 year in minutes
        'path' => null,
        'domain' => null,
        'secure' => null,             // null = auto-detect (recommended)
        'http_only' => true,
        'same_site' => 'lax',
    ],

];
