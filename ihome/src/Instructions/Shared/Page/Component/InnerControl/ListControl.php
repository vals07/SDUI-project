<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\InnerControl;

/**
 * Описывает контрол списка
 */
final class ListControl extends AbstractInnerControl
{
    public function __construct(
        ?string $url = null,
        ?string $urlData = null,
        ?string $dopParams = null,
        ?string $urlSelect = null
    ) {
        parent::__construct('list', $url, $urlData, $dopParams, $urlSelect);
    }
}
