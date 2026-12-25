<?php

declare(strict_types=1);

namespace Krewire\Ai;

final class Message
{
    public function __construct(public readonly string $role, public readonly string $content) {}
    public static function user(string $content): self { return new self('user', $content); }
}
