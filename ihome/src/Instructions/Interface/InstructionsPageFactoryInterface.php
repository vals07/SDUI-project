<?php

declare(strict_types=1);

namespace Msf\Instructions\Interface;

/**
 * Описывает фабрику, которая собирает части страницы фабрики инструкций
 */
interface InstructionsPageFactoryInterface
{
    /**
     * Возвращает заголовок страницы
     *
     * @return string Заголовок страницы
     */
    public function createPageTitle(): string;

    /**
     * Возвращает метаописание колонок таблицы
     *
     * @return list<array<string, mixed>> Описание колонок таблицы
     */
    public function createTableMeta(): array;

    /**
     * Возвращает основные фильтры страницы
     *
     * @return list<array<string, mixed>> Список основных фильтров
     */
    public function createMainFilters(): array;

    /**
     * Возвращает верхние элементы управления страницы
     *
     * @return list<array<string, mixed>> Список верхних элементов управления
     */
    public function createTopControls(): array;

    /**
     * Возвращает нижние элементы управления страницы
     *
     * @return list<array<string, mixed>> Список нижних элементов управления
     */
    public function createBottomControls(): array;
}
