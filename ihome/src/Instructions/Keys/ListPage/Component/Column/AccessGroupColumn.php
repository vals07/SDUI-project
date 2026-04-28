<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Component\Column;

use Msf\Instructions\Shared\Page\Component\Column\AbstractColumn;

/**
 * Описывает колонку доступа
 */
final class AccessGroupColumn extends AbstractColumn
{
    public function __construct() {
        parent::__construct('access_group', 'Доступ', 'text', false, false, false);
    }
}
