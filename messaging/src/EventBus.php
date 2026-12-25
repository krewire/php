<?php

declare(strict_types=1);

namespace Krewire\Messaging;

final class EventBus
{
    /** @var array<string, list<callable(mixed): void>> */
    private array $handlers = [];

    public function subscribe(string $topic, callable $handler): void { $this->handlers[$topic][] = $handler; }

    public function publish(string $topic, mixed $payload): void
    {
        foreach ($this->handlers[$topic] ?? [] as $handler) {
            $handler($payload);
        }
    }
}
