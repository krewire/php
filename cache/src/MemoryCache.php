<?php

declare(strict_types=1);

namespace Krewire\Cache;

final class MemoryCache
{
    /** @var array<string, array{value: mixed, expires_at: int|null}> */
    private array $entries = [];

    public function set(string $key, mixed $value, ?int $expiresAt = null): void
    {
        $this->entries[$key] = ['value' => $value, 'expires_at' => $expiresAt];
    }

    public function get(string $key, int $now): mixed
    {
        if (!isset($this->entries[$key])) {
            return null;
        }
        $entry = $this->entries[$key];
        if ($entry['expires_at'] !== null && $now >= $entry['expires_at']) {
            unset($this->entries[$key]);
            return null;
        }
        return $entry['value'];
    }

    public function delete(string $key): void
    {
        unset($this->entries[$key]);
    }
}
