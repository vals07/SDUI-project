<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\Column;

/**
 * Описывает колонку названия
 */
final class TitleColumn extends AbstractColumn
{
    public function __construct() {
        parent::__construct('title', 'Название');
    }
}
