<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Component\Filter;

use Msf\Instructions\Shared\Page\Component\Filter\AbstractFilter;
use Msf\Instructions\Shared\Page\Component\InnerControl\CombolistControl;

/**
 * Описывает фильтр типа ключа
 */
final class KeyTypesFilter extends AbstractFilter
{
    public function __construct(string $url) {
        parent::__construct(
            15,
            'key_types',
            'Тип ключа',
            new CombolistControl($url, $url)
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
            'placeholder' => 'Выберите тип ключа',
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
