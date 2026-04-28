<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\Filter;

use Msf\Instructions\Shared\Page\Component\InnerControl\SubmitControl;

/**
 * Описывает кнопку применения фильтров
 */
final class ApplyButton extends AbstractFilter
{
    public function __construct() {
        parent::__construct(
            1,
            'apply',
            'Применить',
            new SubmitControl()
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
