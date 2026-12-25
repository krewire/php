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


assertTrue(\Krewire\Util\Util::slugify('Hello Krewire! ') === 'hello-krewire', 'Util::slugify');
assertTrue(\Krewire\Util\Util::paginate([1, 2, 3, 4], 2, 2)['items'] === [3, 4], 'Util::paginate');
assertTrue(\Krewire\Config\Loader::load(['port' => 8080, 'debug' => false], [], ['KRW_PORT' => '9090', 'KRW_DEBUG' => 'true']) === ['port' => 9090, 'debug' => true], 'Config\Loader::load');
$cache = new \Krewire\Cache\MemoryCache();
$cache->set('k', 'v', 100);
assertTrue($cache->get('k', 50) === 'v' && $cache->get('k', 100) === null, 'MemoryCache TTL');
$n = 0;
assertTrue(\Krewire\Async\Resilience::retry(2, static function () use (&$n): string { if (++$n < 2) throw new \RuntimeException('x'); return 'ok'; }) === 'ok', 'Resilience::retry');
$repo = new \Krewire\Data\MemoryRepository();
$repo->put('1', 'alpha');
assertTrue($repo->get('1') === 'alpha' && $repo->count() === 1 && $repo->delete('1'), 'MemoryRepository');
$bus = new \Krewire\Messaging\EventBus();
$seen = [];
$bus->subscribe('t', static function (mixed $v) use (&$seen): void { $seen[] = $v; });
$bus->publish('t', 'hi');
assertTrue($seen === ['hi'], 'EventBus');
$health = new \Krewire\Observability\HealthRegistry();
$health->record('db', true);
assertTrue($health->report()['ok'] === true, 'HealthRegistry');
assertTrue(count(\Krewire\Infra\Planner::diff(['a', 'b'], ['b', 'c'])) === 3, 'Infra\Planner::diff');
assertTrue(\Krewire\Runtime\Workgraph::topoSort(['app' => ['core'], 'core' => []]) === ['core', 'app'], 'Workgraph::topoSort');
assertTrue(\Krewire\Ai\Message::user('hi')->content === 'hi', 'Ai\Message');
$clk = new \Krewire\Testing\FakeClock(10);
$clk->advance(5);
assertTrue($clk->now() === 15, 'Testing\FakeClock');
assertTrue(\Krewire\Tui\Term::stripAnsi("\x1b[32mok\x1b[0m") === 'ok', 'Tui\Term::stripAnsi');
assertTrue(\Krewire\Ui\Html::element('span', '<a>') === '<span>&lt;a&gt;</span>', 'Ui\Html::element');
$app = new \Krewire\App\Application('demo');
$app->register('http');
$app->boot();
assertTrue($app->state === 'booted' && $app->providers() === ['http'], 'App\Application');

echo "ALL_PHP_TESTS_PASSED\n";
