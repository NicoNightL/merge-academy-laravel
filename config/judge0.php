<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Judge0 Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL for the Judge0 API. Default is the official Judge0 API.
    | For local development, you can use a local Judge0 instance.
    |
    */

    'base_url' => env('JUDGE0_BASE_URL', 'https://api.judge0.com'),

    /*
    |--------------------------------------------------------------------------
    | Judge0 API Key
    |--------------------------------------------------------------------------
    |
    | Optional API key for authenticated requests to Judge0.
    |
    */

    'api_key' => env('JUDGE0_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    |
    | Timeout in seconds for Judge0 API requests.
    |
    */

    'timeout' => env('JUDGE0_TIMEOUT', 30),
];
