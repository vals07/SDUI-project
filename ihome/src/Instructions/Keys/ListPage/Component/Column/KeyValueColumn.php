<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Component\Column;

use Msf\Instructions\Shared\Page\Component\Column\AbstractColumn;

/**
 * Описывает колонку значения ключа
 */
final class KeyValueColumn extends AbstractColumn
{
    public function __construct() {
        parent::__construct('key_value', 'Значение ключа', 'text', false, true, false);
    }
}
