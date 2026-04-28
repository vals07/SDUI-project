<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Component\Column;

use Msf\Instructions\Shared\Page\Component\Column\AbstractColumn;

/**
 * Описывает колонку даты создания
 */
final class DtCreateColumn extends AbstractColumn
{
    public function __construct() {
        parent::__construct('dt_create', 'Дата создания', 'date', false, false, false);
    }
}
