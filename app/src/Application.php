<?php

declare(strict_types=1);

namespace Krewire\App;

final class Application
{
    public string $state = 'created';
    /** @var list<string> */
    private array $providers = [];

    public function __construct(public readonly string $name) {}
    public function register(string $provider): void { $this->providers[] = $provider; }
    public function boot(): void { $this->state = 'booted'; }
    public function shutdown(): void { $this->state = 'stopped'; }
    /** @return list<string> */
    public function providers(): array { return $this->providers; }
}
