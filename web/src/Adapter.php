<?php

declare(strict_types=1);

namespace Krewire\Web;

use Krewire\Core\Bridge\Bridge;

/**
 * Framework-agnostic HTTP adapter bridging Laravel, Symfony, or plain PHP apps
 * to Krewire runtime context, Bearer auth, and standard error envelopes.
 */
final class Adapter
{
    /**
     * @param array<string, string> $headers
     * @param array<string, string> $env
     * @return array{context: array{env: string, debug: bool, auth_url: string, request_id: string}, token: string}
     */
    public static function fromHeaders(array $headers, array $env = []): array
    {
        $reqId = (string) ($headers['X-Request-Id'] ?? $headers['x-request-id'] ?? '');
        $auth = $headers['Authorization'] ?? $headers['authorization'] ?? null;

        return [
            'context' => Bridge::readContext($env, $reqId),
            'token' => Bridge::extractBearerToken($auth),
        ];
    }

    /**
     * @return array{error: array<string, string>}
     */
    public static function unauthorized(string $message = 'missing or invalid bearer token', string $requestId = ''): array
    {
        return Bridge::errorEnvelope('UNAUTHORIZED', $message, $requestId);
    }
}
