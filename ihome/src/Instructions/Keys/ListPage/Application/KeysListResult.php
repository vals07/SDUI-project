<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Application;

/**
 * Результат выборки списка ключей доступа
 */
final class KeysListResult
{
    public function __construct(
        public readonly int $count,
        public readonly array $items
    ) {
    }

    /**
     * Возвращает строки списка в виде массива
     *
     * @return list<array<string, mixed>> Строки списка в виде массива
     */
    public function itemsToArray(): array {

        return array_map(
            static fn (KeysListItem $item): array => $item->toArray(),
            $this->items
        );
    }
}
