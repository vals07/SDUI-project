<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Component\Filter;

use Msf\Instructions\Shared\Page\Component\Filter\AbstractFilter;
use Msf\Instructions\Shared\Page\Component\InnerControl\DateControl;

/**
 * Описывает фильтр срока действия
 */
final class DtEndFilter extends AbstractFilter
{
    public function __construct() {
        parent::__construct(
            8,
            'dt_end',
            'Срок действия',
            new DateControl()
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
            'placeholder' => 'Укажите срок действия',
        ];
    }
}
