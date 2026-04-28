<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\InnerControl;

/**
 * Описывает контрол подтверждения
 */
final class SubmitControl extends AbstractInnerControl
{
    public function __construct() {
        parent::__construct('submit');
    }
}
