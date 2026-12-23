<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/bridge/src/Bridge.php';

use Krewire\Core\Bridge\Bridge;

$ctx = Bridge::readContext([
    'KRW_ENV' => 'production',
    'KRW_DEBUG' => 'true',
    'KRW_AUTH_URL' => 'https://auth.krewire.com',
], 'req-php-1');

assert($ctx['env'] === 'production');
assert($ctx['debug'] === true);
assert($ctx['auth_url'] === 'https://auth.krewire.com');
assert($ctx['request_id'] === 'req-php-1');

assert(Bridge::extractBearerToken('Bearer tok_php') === 'tok_php');
assert(Bridge::extractBearerToken('Basic xyz') === '');

$env = Bridge::errorEnvelope('FORBIDDEN', 'denied', 'req-php-1');
assert($env['error']['code'] === 'FORBIDDEN');
assert($env['error']['request_id'] === 'req-php-1');

echo "PHP BridgeTest OK\n";
