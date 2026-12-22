<?php

declare(strict_types=1);

namespace Krewire\Mcp;

use Krewire\Core\Errors\ErrorCode;
use Krewire\Core\Errors\KrewireException;
use Krewire\Web\HttpClient;

final class McpClient
{
    private int $nextId = 0;

    /**
     * @param array<string, string> $headers
     */
    public function __construct(
        private readonly string $endpoint,
        private readonly HttpClient $client = new HttpClient(),
        private readonly array $headers = [],
    ) {
    }

    /**
     * @param array<string, mixed>|null $params
     */
    public function call(string $method, ?array $params = null): mixed
    {
        $this->nextId++;
        $payload = [
            'jsonrpc' => '2.0',
            'id' => $this->nextId,
            'method' => $method,
        ];
        if ($params !== null) {
            $payload['params'] = $params;
        }

        $resp = $this->client->postJson($this->endpoint, $payload, $this->headers);
        if (!is_array($resp)) {
            throw new KrewireException(ErrorCode::INTERNAL, 'invalid JSON-RPC response');
        }
        if (isset($resp['error']) && $resp['error'] !== null) {
            $msg = is_array($resp['error']) ? (string) ($resp['error']['message'] ?? 'RPC error') : (string) $resp['error'];
            throw new KrewireException(ErrorCode::INTERNAL, "MCP error: {$msg}");
        }
        return $resp['result'] ?? null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function listTools(): array
    {
        $result = $this->call('tools/list');
        if (is_array($result) && isset($result['tools']) && is_array($result['tools'])) {
            return $result['tools'];
        }
        return [];
    }

    /**
     * @param array<string, mixed> $arguments
     */
    public function callTool(string $name, array $arguments = []): mixed
    {
        return $this->call('tools/call', ['name' => $name, 'arguments' => $arguments]);
    }
}
