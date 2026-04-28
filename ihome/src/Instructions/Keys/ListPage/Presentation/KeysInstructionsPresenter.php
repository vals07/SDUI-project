<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Presentation;

use Msf\Instructions\Keys\ListPage\Application\KeysListResult;

/**
 * Собирает legacy-ответ instructions для страницы keys
 */
final class KeysInstructionsPresenter implements KeysInstructionsPresenterInterface
{
    /**
     * Возвращает legacy-ответ instructions
     *
     * @param string $pageTitle Заголовок страницы
     * @param list<array<string, mixed>> $tableMeta Описание колонок таблицы
     * @param list<array<string, mixed>> $filterMain Основные фильтры страницы
     * @param list<array<string, mixed>> $filterTop Верхние элементы управления страницы
     * @param list<array<string, mixed>> $filterBottom Нижние элементы управления страницы
     * @param KeysListResult $result Результат списка ключей
     * @param bool $withTableData Флаг необходимости вернуть данные таблицы
     * @return array<string, mixed> Готовый legacy-ответ instructions
     */
    public function present(
        string $pageTitle,
        array $tableMeta,
        array $filterMain,
        array $filterTop,
        array $filterBottom,
        KeysListResult $result,
        bool $withTableData
    ): array {
        $table = [
            'count' => $result->count,
            'meta' => $tableMeta,
        ];

        if ($withTableData) {
            $table['data'] = $result->itemsToArray();
        }

        return [
            'meta' => [
                'title' => $pageTitle,
            ],
            'table' => $table,
            'filter' => [
                'main' => $filterMain,
                'top' => $filterTop,
                'bottom' => $filterBottom,
            ],
        ];
    }
}
