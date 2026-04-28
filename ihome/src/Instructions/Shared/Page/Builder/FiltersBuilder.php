<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Builder;

use Msf\Instructions\Shared\Page\Component\Filter\AbstractFilter;

/**
 * Собирает фильтры страницы
 */
final class FiltersBuilder
{
    private array $filters = [];

    /**
     * Добавляет фильтр в набор
     *
     * @param AbstractFilter $filter Фильтр страницы
     * @return self Текущий builder
     */
    public function addFilter(AbstractFilter $filter): self {
        $this->filters[] = $filter->build();

        return $this;
    }

    /**
     * Возвращает собранные фильтры
     *
     * @return list<array<string, mixed>> Фильтры страницы
     */
    public function build(): array {

        return $this->filters;
    }
}
