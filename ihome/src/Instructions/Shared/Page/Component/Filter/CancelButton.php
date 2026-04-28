<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\Filter;

use Msf\Instructions\Shared\Page\Component\InnerControl\CancelControl;

/**
 * Описывает кнопку сброса фильтров
 */
final class CancelButton extends AbstractFilter
{
    public function __construct() {
        parent::__construct(
            2,
            'clear',
            'Сбросить',
            new CancelControl()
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
        ];
    }
}
