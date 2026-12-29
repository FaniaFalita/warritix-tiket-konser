<?php

return [
    'client_id'     => env('DOKU_CLIENT_ID'),
    'secret_key'    => env('DOKU_SECRET_KEY'),
    'is_production' => env('DOKU_IS_PRODUCTION', false),
    'base_url'      => env('DOKU_IS_PRODUCTION', false)
        ? base64_decode('aHR0cHM6Ly9hcGkuZG9rdS5jb20=')
        : base64_decode('aHR0cHM6Ly9hcGktc2FuZGJveC5kb2t1LmNvbQ=='),
    'js_url'        => env('DOKU_IS_PRODUCTION', false)
        ? base64_decode('aHR0cHM6Ly9qb2t1bC5kb2t1LmNvbS9qb2t1bC1jaGVja291dC1qcy92MS9qb2t1bC1jaGVja291dC0xLjAuMC5qcw==')
        : base64_decode('aHR0cHM6Ly9zYW5kYm94LmRva3UuY29tL2pva3VsLWNoZWNrb3V0LWpzL3YxL2pva3VsLWNoZWNrb3V0LTEuMC4wLmpz'),
];