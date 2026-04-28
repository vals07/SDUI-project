<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Component\Column;

use Msf\Instructions\Shared\Page\Component\Column\AbstractColumn;

/**
 * Описывает колонку срока действия
 */
final class DtEndColumn extends AbstractColumn
{
    public function __construct() {
        parent::__construct('dt_end', 'Срок действия', 'date', false, false, false);
    }
}
