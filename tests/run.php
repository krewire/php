<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Krewire\Core\Config\Config;
use Krewire\Core\Env\Env;
use Krewire\Core\Errors\ErrorCode;
use Krewire\Core\Errors\KrewireException;
use Krewire\Core\Log\Logger;
use Krewire\Mcp\McpClient;
use Krewire\Security\SafeGuard;
use Krewire\Security\Validation\Validator;
use Krewire\Web\HttpClient;

function assertTrue(bool $cond, string $msg): void
{
    if (!$cond) {
        fwrite(STDERR, "FAIL: {$msg}\n");
        exit(1);
    }
}

$err = new KrewireException(ErrorCode::UNAVAILABLE, 'db down', null, ['host' => 'db']);
assertTrue($err->toArray()['code'] === 'UNAVAILABLE', 'KrewireException::toArray');

assertTrue(Env::resolveSecretRefs('Bearer ${env:TOK}', ['TOK' => 'abc']) === 'Bearer abc', 'Env::resolveSecretRefs');

$lines = [];
$log = new Logger('info', 'api', ['env' => 'test'], static function (string $l) use (&$lines): void {
    $lines[] = $l;
});
$log->debug('skip');
$log->info('ready');
assertTrue(count($lines) === 1 && str_contains($lines[0], '"service":"api"'), 'Logger::emit');

assertTrue(SafeGuard::safePath('/var/app', 'sub/file.txt') === '/var/app/sub/file.txt', 'SafeGuard::safePath');
$escaped = false;
try {
    SafeGuard::safePath('/var/app', '../etc/passwd');
} catch (KrewireException) {
    $escaped = true;
}
assertTrue($escaped, 'SafeGuard::safePath rejects traversal');

$ssrf = false;
try {
    SafeGuard::safeUrl('http://127.0.0.1:8080');
} catch (KrewireException) {
    $ssrf = true;
}
assertTrue($ssrf, 'SafeGuard::safeUrl blocks loopback');
assertTrue(SafeGuard::safeUrl('https://go.krewire.com/core/errors') === 'https://go.krewire.com/core/errors', 'SafeGuard::safeUrl allows public');

$expanded = Config::expandSecrets(['auth' => ['token' => 'Bearer ${env:TOK}'], 'retries' => 3], ['TOK' => 'abc']);
assertTrue($expanded['auth']['token'] === 'Bearer abc' && $expanded['retries'] === 3, 'Config::expandSecrets');

assertTrue(Validator::requireNonEmpty('name', '  ada  ') === 'ada', 'Validator::requireNonEmpty');
Validator::minLength('pw', 'secret', 4);
Validator::maxLength('code', 'abc', 3);
Validator::email('email', 'ada@example.com');
Validator::inRange('port', 8080, 1, 65535);
$badEmail = false;
try {
    Validator::email('email', 'bad-email');
} catch (KrewireException) {
    $badEmail = true;
}
assertTrue($badEmail, 'Validator::email rejects invalid email');

$http = new HttpClient();
$blockedHttp = false;
try {
    $http->getJson('http://127.0.0.1:8080/health');
} catch (KrewireException) {
    $blockedHttp = true;
}
assertTrue($blockedHttp, 'HttpClient blocks loopback by default');

$mcp = new McpClient('http://127.0.0.1:8080/mcp', $http);
$blockedMcp = false;
try {
    $mcp->listTools();
} catch (KrewireException) {
    $blockedMcp = true;
}
assertTrue($blockedMcp, 'McpClient enforces SafeGuard via HttpClient');

echo "ALL_PHP_TESTS_PASSED\n";
