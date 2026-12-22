<?php

declare(strict_types=1);

namespace Krewire\Web;

use Krewire\Core\Errors\ErrorCode;
use Krewire\Core\Errors\KrewireException;
use Krewire\Security\SafeGuard;

final class HttpClient
{
    /**
     * @param array<string, string> $defaultHeaders
     */
    public function __construct(
        private readonly bool $allowPrivate = false,
        private readonly float $timeout = 15.0,
        private readonly array $defaultHeaders = [],
    ) {
    }

    /**
     * @param array<string, string> $headers
     * @return array<mixed>|null
     */
    public function requestJson(string $method, string $url, mixed $body = null, array $headers = []): ?array
    {
        $target = SafeGuard::safeUrl($url, $this->allowPrivate);
        $merged = array_merge(['Accept' => 'application/json'], $this->defaultHeaders, $headers);
        $content = null;
        if ($body !== null) {
            $encoded = json_encode($body, JSON_THROW_ON_ERROR);
            $content = $encoded;
            if (!array_key_exists('Content-Type', $merged)) {
                $merged['Content-Type'] = 'application/json';
            }
        }

        $headerLines = [];
        foreach ($merged as $k => $v) {
            $headerLines[] = "{$k}: {$v}";
        }

        $opts = [
            'http' => [
                'method' => strtoupper($method),
                'header' => implode("\r\n", $headerLines),
                'timeout' => $this->timeout,
                'ignore_errors' => true,
            ],
        ];
        if ($content !== null) {
            $opts['http']['content'] = $content;
        }

        $context = stream_context_create($opts);
        $raw = @file_get_contents($target, false, $context);
        if ($raw === false) {
            throw new KrewireException(ErrorCode::UNAVAILABLE, "request failed for {$method} {$target}");
        }
        if ($raw === '') {
            return null;
        }
        $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        return is_array($decoded) ? $decoded : null;
    }

    /**
     * @param array<string, string> $headers
     * @return array<mixed>|null
     */
    public function getJson(string $url, array $headers = []): ?array
    {
        return $this->requestJson('GET', $url, null, $headers);
    }

    /**
     * @param array<string, string> $headers
     * @return array<mixed>|null
     */
    public function postJson(string $url, mixed $body, array $headers = []): ?array
    {
        return $this->requestJson('POST', $url, $body, $headers);
    }
}
