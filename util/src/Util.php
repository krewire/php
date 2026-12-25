<?php

declare(strict_types=1);

namespace Krewire\Util;

final class Util
{
    public static function slugify(string $input): string
    {
        $slug = strtolower(trim($input));
        $slug = (string) preg_replace('/[^a-z0-9]+/', '-', $slug);
        return trim($slug, '-');
    }

    /** @param list<mixed> $items */
    public static function paginate(array $items, int $page = 1, int $pageSize = 20): array
    {
        $safeSize = max(1, $pageSize);
        $safePage = max(1, $page);
        $total = count($items);
        return [
            'items' => array_slice($items, ($safePage - 1) * $safeSize, $safeSize),
            'page' => $safePage,
            'page_size' => $safeSize,
            'total' => $total,
            'total_pages' => max(1, (int) ceil($total / $safeSize)),
        ];
    }
}
