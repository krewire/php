<?php

declare(strict_types=1);

namespace Krewire\Infra;

final class Planner
{
    /** @param list<string> $desired @param list<string> $current @return list<array{id: string, action: string}> */
    public static function diff(array $desired, array $current): array
    {
        $curSet = array_flip($current);
        $desSet = array_flip($desired);
        $out = [];
        foreach ($desired as $id) {
            $out[] = ['id' => $id, 'action' => isset($curSet[$id]) ? 'noop' : 'create'];
        }
        foreach ($current as $id) {
            if (!isset($desSet[$id])) {
                $out[] = ['id' => $id, 'action' => 'delete'];
            }
        }
        return $out;
    }
}
