<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\Filter;

use Msf\Instructions\Shared\Page\Component\InnerControl\CombolistControl;

/**
 * Описывает фильтр объекта
 */
final class ComplexFilter extends AbstractFilter
{
    public function __construct(string $url) {
        parent::__construct(
            4,
            'complex_id',
            'Объект',
            new CombolistControl($url)
        );
    }

    /**
     * Возвращает состояние фильтра
     *
     * @return array<string, mixed> Состояние фильтра
     */
    protected function buildState(): array {

        return [
            'value' => '',
            'placeholder' => 'Выберите объект',
        ];
    }

    /**
     * Возвращает список значений фильтра
     *
     * @return list<array<string, mixed>> Список значений фильтра
     */
    protected function buildList(): ?array {

        return [];
    }
}
