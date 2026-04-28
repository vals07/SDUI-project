<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Builder;

use Msf\Instructions\Shared\Page\Component\Column\AbstractColumn;

/**
 * Собирает колонки таблицы
 */
final class ColumnsBuilder
{
    private array $columns = [];

    /**
     * Добавляет колонку в набор
     *
     * @param AbstractColumn $column Колонка таблицы
     * @return self Текущий builder
     */
    public function addColumn(AbstractColumn $column): self {
        $this->columns[] = $column->build();

        return $this;
    }

    /**
     * Возвращает собранные колонки
     *
     * @return list<array<string, mixed>> Колонки таблицы
     */
    public function build(): array {

        return $this->columns;
    }
}
