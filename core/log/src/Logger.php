<?php

declare(strict_types=1);

namespace Krewire\Core\Log;

final class Logger
{
    private const RANKS = ['debug' => 10, 'info' => 20, 'warn' => 30, 'error' => 40];

    /** @var callable(string): void */
    private $sink;

    /**
     * @param array<string, mixed> $baseFields
     * @param ?callable(string): void $sink
     */
    public function __construct(
        private readonly string $level = 'info',
        private readonly ?string $service = null,
        private readonly array $baseFields = [],
        ?callable $sink = null,
    ) {
        $this->sink = $sink ?? static function (string $line): void {
            fwrite(STDERR, $line . PHP_EOL);
        };
    }

    /** @param array<string, mixed> $fields */
    public function info(string $msg, array $fields = []): void
    {
        $this->emit('info', $msg, $fields);
    }

    /** @param array<string, mixed> $fields */
    public function debug(string $msg, array $fields = []): void
    {
        $this->emit('debug', $msg, $fields);
    }

    /** @param array<string, mixed> $fields */
    public function error(string $msg, array $fields = []): void
    {
        $this->emit('error', $msg, $fields);
    }

    /** @param array<string, mixed> $fields */
    private function emit(string $level, string $msg, array $fields): void
    {
        if ((self::RANKS[$level] ?? 20) < (self::RANKS[$this->level] ?? 20)) {
            return;
        }
        $record = array_merge(
            ['ts' => gmdate('c'), 'level' => $level, 'msg' => $msg],
            $this->service !== null ? ['service' => $this->service] : [],
            $this->baseFields,
            $fields,
        );
        ($this->sink)((string) json_encode($record, JSON_THROW_ON_ERROR));
    }
}
