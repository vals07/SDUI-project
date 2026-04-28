<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\TopElement;

use Msf\Instructions\Shared\Page\Component\InnerControl\AddDeviceControl;

/**
 * Описывает верхний элемент добавления сущности
 */
final class AddEntityTopElement extends AbstractTopElement
{
    public function __construct(string $url) {
        parent::__construct(6, 'add_entity', '', new AddDeviceControl($url), 'right');
    }
}
