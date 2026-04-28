<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\Column;

/**
 * Описывает колонку идентификатора
 */
final class IdColumn extends AbstractColumn
{
    public function __construct() {
        parent::__construct('id', 'ID', 'int', true);
    }
}
