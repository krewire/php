<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/bridge/src/Bridge.php';
require_once __DIR__ . '/../web/src/Adapter.php';

use Krewire\Web\Adapter;

$res = Adapter::fromHeaders(
    ['Authorization' => 'Bearer tok_laravel', 'X-Request-Id' => 'req-php-web-1'],
    ['KRW_ENV' => 'production', 'KRW_DEBUG' => '1']
);

assert($res['context']['env'] === 'production');
assert($res['context']['debug'] === true);
assert($res['context']['request_id'] === 'req-php-web-1');
assert($res['token'] === 'tok_laravel');

$err = Adapter::unauthorized('denied', 'req-php-web-1');
assert($err['error']['code'] === 'UNAUTHORIZED');
assert($err['error']['request_id'] === 'req-php-web-1');

echo "PHP AdapterTest OK\n";
