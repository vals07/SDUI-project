<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Component\Column;

use Msf\Instructions\Shared\Page\Component\Column\AbstractColumn;

/**
 * Описывает колонку ФИО
 */
final class FullnameColumn extends AbstractColumn
{
    public function __construct() {
        parent::__construct('fullname', 'ФИО', 'text', false, false, false);
    }
}
