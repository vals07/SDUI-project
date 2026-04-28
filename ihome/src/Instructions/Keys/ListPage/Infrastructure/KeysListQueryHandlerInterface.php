<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Infrastructure;

use Msf\Instructions\Keys\ListPage\Application\KeysListParams;
use Msf\Instructions\Keys\ListPage\Application\KeysListResult;

/**
 * Описывает обработчик запроса для страницы Ключи доступа
 */
interface KeysListQueryHandlerInterface
{
    /**
     * Возвращает данные списка ключей в соответствии с переданными параметрами
     *
     * @param string $token Токен авторизации
     * @param KeysListParams $params Параметры фильтрации и пагинации
     * @return KeysListResult Список ключей
     */
    public function handle(string $token, KeysListParams $params): KeysListResult;
}
