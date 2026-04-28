<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\InnerControl;

/**
 * Описывает контрол добавления сущности
 */
final class AddDeviceControl extends AbstractInnerControl
{
    public function __construct(?string $url = null) {
        parent::__construct('add_device', $url);
    }
}
