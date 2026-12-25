<?php

declare(strict_types=1);

namespace Krewire\Observability;

final class HealthRegistry
{
    /** @var array<string, bool> */
    private array $checks = [];

    public function record(string $name, bool $ok): void { $this->checks[$name] = $ok; }

    /** @return array{ok: bool, checks: array<string, bool>} */
    public function report(): array
    {
        return ['ok' => !in_array(false, $this->checks, true), 'checks' => $this->checks];
    }
}
