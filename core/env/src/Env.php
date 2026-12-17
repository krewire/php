<?php

declare(strict_types=1);

namespace Krewire\Core\Env;

use Krewire\Core\Errors\ErrorCode;
use Krewire\Core\Errors\KrewireException;

final class Env
{
    /** @param array<string, string> $source */
    public static function get(string $key, ?string $default = null, ?array $source = null): ?string
    {
        $val = $source !== null ? ($source[$key] ?? null) : (getenv($key) !== false ? (string) getenv($key) : null);
        return ($val !== null && $val !== '') ? $val : $default;
    }

    /** @param array<string, string> $source */
    public static function require(string $key, ?array $source = null): string
    {
        $val = self::get($key, null, $source);
        if ($val === null) {
            throw new KrewireException(ErrorCode::INVALID_ARGUMENT, "missing required environment variable: {$key}");
        }
        return $val;
    }

    /** @param array<string, string> $source */
    public static function resolveSecretRefs(string $input, ?array $source = null): string
    {
        return (string) preg_replace_callback(
            '/\$\{env:([A-Za-z_][A-Za-z0-9_]*)\}/',
            static function (array $m) use ($source): string {
                $val = self::get($m[1], null, $source);
                if ($val === null) {
                    throw new KrewireException(ErrorCode::INVALID_ARGUMENT, "unresolved secret reference: {$m[1]}");
                }
                return $val;
            },
            $input,
        );
    }
}
