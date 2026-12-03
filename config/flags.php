<?php

declare(strict_types=1);

return [
    'default' => false,
    'environment' => env('APP_ENV', 'production'),
    // HTTP routes. A framework route switch (folded into the cached route table's signature),
    // so flipping FLAGS_ROUTES_ENABLED rebuilds the table. Off removes every route this
    // extension registers while keeping its services, for hosts that mount their own API.
    'routes_enabled' => env('FLAGS_ROUTES_ENABLED', true),
];
