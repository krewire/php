<?php

declare(strict_types=1);

namespace Krewire\Core\Bridge;

/**
 * Cross-language Krewire polyglot bridge contract for PHP services.
 */
final class Bridge
{
    /**
     * Resolve Krewire runtime context from KRW_* environment variables.
     *
     * @param array<string, string> $env
     * @return array{env: string, debug: bool, auth_url: string, request_id: string}
     */
    public static function readContext(array $env, string $requestId = ''): array
    {
        $rawDebug = strtolower(trim((string) ($env['KRW_DEBUG'] ?? '')));
        $rawEnv = trim((string) ($env['KRW_ENV'] ?? ''));

        return [
            'env' => $rawEnv !== '' ? $rawEnv : 'local',
            'debug' => in_array($rawDebug, ['1', 'true', 'yes'], true),
            'auth_url' => trim((string) ($env['KRW_AUTH_URL'] ?? '')),
            'request_id' => $requestId !== '' ? $requestId : trim((string) ($env['KRW_REQUEST_ID'] ?? '')),
        ];
    }

    /**
     * Extract a Bearer token from an Authorization header.
     */
    public static function extractBearerToken(?string $authorizationHeader): string
    {
        if ($authorizationHeader === null) {
            return '';
        }
        $trimmed = trim($authorizationHeader);
        if (strlen($trimmed) < 7 || strtolower(substr($trimmed, 0, 7)) !== 'bearer ') {
            return '';
        }

        return trim(substr($trimmed, 7));
    }

    /**
     * Build a canonical Krewire cross-service error envelope.
     *
     * @return array{error: array<string, string>}
     */
    public static function errorEnvelope(string $code, string $message, string $requestId = ''): array
    {
        $err = ['code' => $code, 'message' => $message];
        if ($requestId !== '') {
            $err['request_id'] = $requestId;
        }

        return ['error' => $err];
    }
}
