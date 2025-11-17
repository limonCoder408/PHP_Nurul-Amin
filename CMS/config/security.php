<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Security Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains security-related configuration for the application.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Configure rate limiting for API endpoints.
    |
    */
    'rate_limiting' => [
        'api' => [
            'max_attempts' => env('API_RATE_LIMIT', 60),
            'decay_minutes' => env('API_RATE_LIMIT_DECAY', 1),
        ],
        'auth' => [
            'max_attempts' => env('AUTH_RATE_LIMIT', 5),
            'decay_minutes' => env('AUTH_RATE_LIMIT_DECAY', 1),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Input Sanitization
    |--------------------------------------------------------------------------
    |
    | Configure input sanitization settings.
    |
    */
    'sanitization' => [
        'enabled' => env('INPUT_SANITIZATION_ENABLED', true),
        'strip_tags' => env('INPUT_STRIP_TAGS', false),
        'max_length' => env('INPUT_MAX_LENGTH', 10000),
    ],

    /*
    |--------------------------------------------------------------------------
    | File Upload Security
    |--------------------------------------------------------------------------
    |
    | Configure file upload security settings.
    |
    */
    'file_upload' => [
        'max_size' => env('MAX_FILE_SIZE', 10240), // KB
        'allowed_mime_types' => [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'video/mp4',
            'video/webm',
            'application/pdf',
        ],
        'scan_for_viruses' => env('SCAN_FILES_FOR_VIRUSES', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Token Security
    |--------------------------------------------------------------------------
    |
    | Configure token security settings.
    |
    */
    'tokens' => [
        'expiration' => env('TOKEN_EXPIRATION', 60 * 24), // minutes
        'refresh_threshold' => env('TOKEN_REFRESH_THRESHOLD', 60), // minutes before expiration
        'max_devices' => env('MAX_DEVICES_PER_USER', 5),
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Security
    |--------------------------------------------------------------------------
    |
    | Configure password security requirements.
    |
    */
    'password' => [
        'min_length' => env('PASSWORD_MIN_LENGTH', 8),
        'require_uppercase' => env('PASSWORD_REQUIRE_UPPERCASE', true),
        'require_lowercase' => env('PASSWORD_REQUIRE_LOWERCASE', true),
        'require_numbers' => env('PASSWORD_REQUIRE_NUMBERS', true),
        'require_symbols' => env('PASSWORD_REQUIRE_SYMBOLS', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Logging
    |--------------------------------------------------------------------------
    |
    | Configure security event logging.
    |
    */
    'logging' => [
        'enabled' => env('SECURITY_LOGGING_ENABLED', true),
        'log_failed_attempts' => env('LOG_FAILED_ATTEMPTS', true),
        'log_suspicious_activity' => env('LOG_SUSPICIOUS_ACTIVITY', true),
    ],
];

