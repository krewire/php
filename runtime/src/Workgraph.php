<?php

declare(strict_types=1);

namespace Krewire\Runtime;

final class Workgraph
{
    /** @param array<string, list<string>> $deps @return list<string> */
    public static function topoSort(array $deps): array
    {
        $state = [];
        $order = [];
        $visit = static function (string $id) use (&$visit, &$state, &$order, $deps): void {
            if (($state[$id] ?? 0) === 2) return;
            if (($state[$id] ?? 0) === 1) throw new \RuntimeException("cycle detected at {$id}");
            $state[$id] = 1;
            foreach ($deps[$id] ?? [] as $dep) {
                $visit($dep);
            }
            $state[$id] = 2;
            $order[] = $id;
        };
        foreach (array_keys($deps) as $id) {
            $visit($id);
        }
        return $order;
    }
}
