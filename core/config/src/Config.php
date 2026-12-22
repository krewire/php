<?php

declare(strict_types=1);

namespace Krewire\Core\Config;

use Krewire\Core\Env\Env;

final class Config
{
    /**
     * Recursively expands `${env:NAME}` references inside string values.
     *
     * @param array<string, string>|null $source
     */
    public static function expandSecrets(mixed $value, ?array $source = null): mixed
    {
        if (is_string($value)) {
            return Env::resolveSecretRefs($value, $source);
        }
        if (is_array($value)) {
            $out = [];
            foreach ($value as $k => $v) {
                $out[$k] = self::expandSecrets($v, $source);
            }
            return $out;
        }
        return $value;
    }
}
