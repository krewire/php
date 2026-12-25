<?php

declare(strict_types=1);

namespace Krewire\Config;

final class Loader
{
    /** @param array<string, mixed> $defaults @param array<string, mixed> $overrides @param array<string, string> $env */
    public static function load(array $defaults, array $overrides = [], array $env = [], string $prefix = 'KRW_'): array
    {
        $out = array_merge($defaults, $overrides);
        foreach ($defaults as $key => $def) {
            $envKey = $prefix . strtoupper($key);
            if (!isset($env[$envKey]) || $env[$envKey] === '') {
                continue;
            }
            $raw = $env[$envKey];
            if (is_bool($def)) {
                $out[$key] = in_array(strtolower($raw), ['1', 'true', 'yes'], true);
            } elseif (is_int($def)) {
                $out[$key] = (int) $raw;
            } else {
                $out[$key] = $raw;
            }
        }
        return $out;
    }
}
