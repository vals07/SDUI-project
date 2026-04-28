<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\TopElement;

use Msf\Instructions\Shared\Page\Component\InnerControl\ShowFilterControl;

/**
 * Описывает верхний элемент показа фильтров
 */
final class ShowFilterTopElement extends AbstractTopElement
{
    public function __construct() {
        parent::__construct(1, 'filter', '', new ShowFilterControl(), 'left');
    }
}
