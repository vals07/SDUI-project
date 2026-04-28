<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Infrastructure;

use Msf\Instructions\Keys\ListPage\Application\KeysListParams;

/**
 * Описывает сборщик параметров списка ключей
 */
interface KeysListParamsBuilderInterface
{
    /**
     * Возвращает объект параметров списка ключей
     *
     * @return KeysListParams Параметры фильтрации и пагинации
     */
    public function build(): KeysListParams;
}
