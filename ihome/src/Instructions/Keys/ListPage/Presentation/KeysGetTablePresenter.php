<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Presentation;

use Msf\Instructions\Keys\ListPage\Application\KeysListResult;

/**
 * Собирает legacy-ответ get-table для страницы keys
 */
final class KeysGetTablePresenter implements KeysGetTablePresenterInterface
{
    /**
     * Возвращает legacy-ответ get-table
     *
     * @param KeysListResult $result Результат списка ключей
     * @return array<string, mixed> Готовый legacy-ответ get-table
     */
    public function present(KeysListResult $result): array {

        return [
            'table' => [
                'count' => $result->count,
                'data' => $result->itemsToArray(),
            ],
        ];
    }
}
