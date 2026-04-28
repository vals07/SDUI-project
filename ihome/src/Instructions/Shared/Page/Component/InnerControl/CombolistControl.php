<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\InnerControl;

/**
 * Описывает выпадающий список
 */
final class CombolistControl extends AbstractInnerControl
{
    public function __construct(
        ?string $url = null,
        ?string $urlData = null,
        ?string $dopParams = null,
        ?string $urlSelect = null
    ) {
        parent::__construct('combolist', $url, $urlData, $dopParams, $urlSelect);
    }
}
