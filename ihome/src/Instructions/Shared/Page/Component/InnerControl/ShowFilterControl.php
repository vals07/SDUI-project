<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\InnerControl;

/**
 * Описывает контрол показа фильтров
 */
final class ShowFilterControl extends AbstractInnerControl
{
    public function __construct() {
        parent::__construct('show_filter');
    }
}
