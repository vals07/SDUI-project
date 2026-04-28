<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\TopElement;

use Msf\Instructions\Shared\Page\Component\InnerControl\SearchControl;

/**
 * Описывает верхний элемент поиска
 */
final class SearchTopElement extends AbstractTopElement
{
    public function __construct() {
        parent::__construct(2, 'search', '', new SearchControl(), 'left');
    }
}
