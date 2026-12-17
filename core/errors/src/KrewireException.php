<?php

declare(strict_types=1);

namespace Krewire\Core\Errors;

use RuntimeException;
use Throwable;

enum ErrorCode: string
{
    case INVALID_ARGUMENT = 'INVALID_ARGUMENT';
    case NOT_FOUND = 'NOT_FOUND';
    case UNAUTHORIZED = 'UNAUTHORIZED';
    case FORBIDDEN = 'FORBIDDEN';
    case CONFLICT = 'CONFLICT';
    case TIMEOUT = 'TIMEOUT';
    case UNAVAILABLE = 'UNAVAILABLE';
    case INTERNAL = 'INTERNAL';
}

final class KrewireException extends RuntimeException
{
    /** @param array<string, mixed> $metadata */
    public function __construct(
        public readonly ErrorCode $errorCode,
        string $message,
        ?Throwable $previous = null,
        public readonly array $metadata = [],
    ) {
        parent::__construct($message, 0, $previous);
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $out = [
            'name' => 'KrewireException',
            'code' => $this->errorCode->value,
            'message' => $this->getMessage(),
        ];
        if ($this->metadata !== []) {
            $out['metadata'] = $this->metadata;
        }
        return $out;
    }
}
