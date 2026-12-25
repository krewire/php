<?php

declare(strict_types=1);

namespace Krewire\Async;

final class Resilience
{
    /** @template T @param callable(): T $fn @return T */
    public static function retry(int $attempts, callable $fn): mixed
    {
        $max = max(1, $attempts);
        for ($i = 1; ; $i++) {
            try {
                return $fn();
            } catch (\Throwable $e) {
                if ($i >= $max) {
                    throw $e;
                }
            }
        }
    }
}
