<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\InnerControl;

/**
 * Описывает контрол выбора даты
 */
final class DateControl extends AbstractInnerControl
{
    public function __construct() {
        parent::__construct('date');
    }
}
