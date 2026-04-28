<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\Filter;

use Msf\Instructions\Shared\Page\Component\InnerControl\CombolistControl;
use Msf\Instructions\Shared\Page\Component\InnerControl\ListControl;

/**
 * Описывает фильтр адреса
 */
final class BuildingFilter extends AbstractFilter
{
    public function __construct(string $url, private readonly bool $withParent = true, bool $asList = false) {
        $control = $asList
            ? new ListControl($url, null, $withParent ? 'complex_id' : null)
            : new CombolistControl($url, null, $withParent ? 'complex_id' : null);

        parent::__construct(
            5,
            'building_id',
            'Адрес',
            $control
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
            'placeholder' => 'Выберите адрес',
        ];
    }

    /**
     * Возвращает родительский фильтр
     *
     * @return array<string, mixed>|null Родительский фильтр
     */
    protected function buildParent(): ?array {
        if (!$this->withParent) {

            return null;
        }

        return [
            'name' => 'complex_id',
            'visible' => true,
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
