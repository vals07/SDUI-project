<?php

declare(strict_types=1);

namespace Msf\Instructions\Interface;

/**
 * Описывает объект входящих параметров, которые используются при отрисовке страницы
 */
interface ParamsInterface
{
    public function toArray(): array;
}
