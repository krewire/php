<?php

declare(strict_types=1);

namespace Krewire\Tui;

final class Term
{
    public static function stripAnsi(string $input): string
    {
        return (string) preg_replace('/\x1b\[[0-9;]*[A-Za-z]/', '', $input);
    }
}
