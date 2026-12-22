<?php

declare(strict_types=1);

namespace Krewire\Security\Validation;

use Krewire\Core\Errors\ErrorCode;
use Krewire\Core\Errors\KrewireException;

final class Validator
{
    public static function requireNonEmpty(string $field, string $value): string
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            throw new KrewireException(ErrorCode::INVALID_ARGUMENT, "{$field} is required");
        }
        return $trimmed;
    }

    private static function charLength(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : (int) preg_match_all('/./us', $value);
    }

    public static function minLength(string $field, string $value, int $min): void
    {
        if (self::charLength($value) < $min) {
            throw new KrewireException(ErrorCode::INVALID_ARGUMENT, "{$field} must be at least {$min} characters");
        }
    }

    public static function maxLength(string $field, string $value, int $max): void
    {
        if (self::charLength($value) > $max) {
            throw new KrewireException(ErrorCode::INVALID_ARGUMENT, "{$field} must be at most {$max} characters");
        }
    }

    public static function email(string $field, string $value): void
    {
        $trimmed = trim($value);
        if (filter_var($trimmed, FILTER_VALIDATE_EMAIL) === false) {
            throw new KrewireException(ErrorCode::INVALID_ARGUMENT, "{$field} must be a valid email address");
        }
    }

    public static function inRange(string $field, int $value, int $min, int $max): void
    {
        if ($value < $min || $value > $max) {
            throw new KrewireException(ErrorCode::INVALID_ARGUMENT, "{$field} must be between {$min} and {$max}");
        }
    }
}
