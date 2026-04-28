<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Presentation;

use Msf\Instructions\Keys\ListPage\Application\KeysListResult;

/**
 * Описывает презентер ответа get-table для страницы keys
 */
interface KeysGetTablePresenterInterface
{
    /**
     * Собирает legacy-ответ get-table
     *
     * @param KeysListResult $result Результат списка ключей
     * @return array<string, mixed> Готовый legacy-ответ get-table
     */
    public function present(KeysListResult $result): array;
}
