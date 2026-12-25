<?php

declare(strict_types=1);

namespace Krewire\Ui;

final class Html
{
    public static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function element(string $tag, string $text): string
    {
        return "<{$tag}>" . self::escape($text) . "</{$tag}>";
    }
}
