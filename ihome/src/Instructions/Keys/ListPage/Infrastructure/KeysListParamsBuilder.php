<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Infrastructure;

use Msf\Instructions\Keys\ListPage\Application\KeysListParams;

/**
 * Собирает объект параметров списка ключей из входящего запроса
 */
class KeysListParamsBuilder implements KeysListParamsBuilderInterface
{
    /**
     * Собирает параметры списка ключей из входящего запроса
     *
     * @return KeysListParams Параметры фильтрации и пагинации списка ключей
     */
    public function build(): KeysListParams {
        return (new KeysListParams())
            ->setBuildingId((string) getparam('building_id'))
            ->setComplexId((string) getparam('complex_id'))
            ->setDtEnd((string) getparam('dt_end'))
            ->setKeyTypes((string) getparam('key_types'))
            ->setLimit((int) getparam('limit'))
            ->setOffset((int) getparam('offset'))
            ->setSortBy((string) getparam('sort_by'))
            ->setSortValue((string) getparam('sort_value'))
            ->setSearch((string) getparam('search'))
            ->setWithData((bool) standart_getparam('with_data', 0))
            ->setExport((int) getparam('export') === 1)
            ->setWithTableData();
    }
}
