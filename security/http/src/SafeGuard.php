<?php

declare(strict_types=1);

namespace Krewire\Security;

use Krewire\Core\Errors\ErrorCode;
use Krewire\Core\Errors\KrewireException;

final class SafeGuard
{
    private const PRIVATE_HOSTS = ['localhost', '127.0.0.1', '::1', '0.0.0.0', '169.254.169.254'];

    public static function safePath(string $root, string $target): string
    {
        if ($root === '' || str_contains($target, "\0")) {
            throw new KrewireException(ErrorCode::FORBIDDEN, 'invalid path input');
        }
        $cleanRoot = rtrim(str_replace('\\', '/', $root), '/');
        $segments = [];
        foreach (explode('/', str_replace('\\', '/', $target)) as $part) {
            if ($part === '' || $part === '.') {
                continue;
            }
            if ($part === '..') {
                if ($segments === []) {
                    throw new KrewireException(ErrorCode::FORBIDDEN, "path escapes root: {$target}");
                }
                array_pop($segments);
                continue;
            }
            $segments[] = $part;
        }
        return $cleanRoot . ($segments === [] ? '' : '/' . implode('/', $segments));
    }

    public static function safeUrl(string $raw, bool $allowPrivate = false): string
    {
        $parts = parse_url($raw);
        if ($parts === false || !isset($parts['scheme'], $parts['host'])) {
            throw new KrewireException(ErrorCode::INVALID_ARGUMENT, "invalid URL: {$raw}");
        }
        $scheme = strtolower($parts['scheme']);
        if (!in_array($scheme, ['http', 'https'], true)) {
            throw new KrewireException(ErrorCode::FORBIDDEN, "disallowed URL scheme: {$scheme}");
        }
        $host = strtolower(trim($parts['host'], '[]'));
        if (!$allowPrivate && self::isPrivateHost($host)) {
            throw new KrewireException(ErrorCode::FORBIDDEN, "SSRF blocked for private host: {$host}");
        }
        return $raw;
    }

    public static function isPrivateHost(string $host): bool
    {
        if (in_array($host, self::PRIVATE_HOSTS, true) || str_ends_with($host, '.local') || str_ends_with($host, '.internal')) {
            return true;
        }
        if (preg_match('/^(10\.|192\.168\.|127\.)/', $host) === 1) {
            return true;
        }
        if (preg_match('/^172\.(\d+)\./', $host, $m) === 1) {
            $n = (int) $m[1];
            if ($n >= 16 && $n <= 31) {
                return true;
            }
        }
        return str_starts_with($host, 'fc') || str_starts_with($host, 'fd') || str_starts_with($host, 'fe80:');
    }
}
