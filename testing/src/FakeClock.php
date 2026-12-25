<?php

declare(strict_types=1);

namespace Krewire\Testing;

final class FakeClock
{
    public function __construct(private int $nowMs = 0) {}
    public function now(): int { return $this->nowMs; }
    public function advance(int $deltaMs): void { $this->nowMs += $deltaMs; }
}
