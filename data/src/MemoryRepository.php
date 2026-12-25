<?php

declare(strict_types=1);

namespace Krewire\Data;

final class MemoryRepository
{
    /** @var array<string, mixed> */
    private array $items = [];

    public function put(string $id, mixed $item): void { $this->items[$id] = $item; }
    public function get(string $id): mixed { return $this->items[$id] ?? null; }
    public function delete(string $id): bool { $had = isset($this->items[$id]); unset($this->items[$id]); return $had; }
    public function count(): int { return count($this->items); }
}
