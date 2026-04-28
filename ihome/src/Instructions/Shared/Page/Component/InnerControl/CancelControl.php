<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\InnerControl;

/**
 * Описывает контрол сброса
 */
final class CancelControl extends AbstractInnerControl
{
    public function __construct() {
        parent::__construct('cancel');
    }
}
