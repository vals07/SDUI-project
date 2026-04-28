<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Presentation;

use Msf\Instructions\Keys\ListPage\Application\KeysListResult;

/**
 * Описывает презентер ответа instructions для страницы keys
 */
interface KeysInstructionsPresenterInterface
{
    /**
     * Собирает legacy-ответ instructions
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
    ): array;
}
