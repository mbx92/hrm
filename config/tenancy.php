<?php

return [
    'central_domains' => array_filter(array_map(
        'trim',
        explode(',', env('TENANCY_CENTRAL_DOMAINS', 'localhost,127.0.0.1,hr.localhost')),
    )),

    'reserved_subdomains' => [
        'www',
        'app',
        'platform',
    ],
];
