<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Infrastructure;

use Msf\Instructions\Keys\ListPage\Application\KeysListItem;
use Msf\Instructions\Keys\ListPage\Application\KeysListParams;
use Msf\Instructions\Keys\ListPage\Application\KeysListResult;

/**
 * Получает и подготавливает данные списка ключей для legacy-ответа
 */
final class KeysListQueryHandler implements KeysListQueryHandlerInterface
{
    private const DEFAULT_LIMIT = 50;
    private const DEFAULT_OFFSET = 0;
    private const SIGNAL_TAGS = 'dt_key';
    private const GET_DEVICES_PATH = '/api/bmsdevice/get-devices/';
    private const DEVICE_INFO_PATH = '/api/bmsdevice/get-device-info/';
    private const PROXY_PATH = '/api/interface/proxy/';
    private const PROXY_PAGE_SUFFIX = '/i_page-keys/';

    /**
     * Возвращает данные списка ключей по токену и параметрам фильтрации
     *
     * @param string $token Токен авторизации
     * @param KeysListParams $params Параметры фильтрации и пагинации
     * @return KeysListResult Результат списка ключей
     */
    public function handle(string $token, KeysListParams $params): KeysListResult {
        $keyTypeTags = implode(',', $this->getKeyTypeTags($params->getKeyTypes()));
        $data = \Controllers\BMSDevice\Devices\Devices::get(
            userdata_id: (int) ($GLOBALS['userdata_id'] ?? 0),
            filters: (object) [
                'params' => 'users',
                'search' => $params->getSearch(),
                'buildings_ids' => validateParamArrayInt($params->getBuildingId()),
                'complexes_ids' => validateParamArrayInt($params->getComplexId()),
                'tags' => $keyTypeTags,
                'compare_signal' => (object) [
                    'tag' => $params->getDtEnd() !== '' ? 'dt_finish' : '',
                    'type' => $params->getDtEnd() !== '' ? 'less' : '',
                    'value' => $params->getDtEnd() !== ''
                        ? strtotime($params->getDtEnd() . ' 23:59:59')
                        : '',
                ],
            ],
            signal_tags: self::SIGNAL_TAGS,
            limit: $params->getLimit() > 0 ? $params->getLimit() : self::DEFAULT_LIMIT,
            offset: $params->getOffset() > 0 ? $params->getOffset() : self::DEFAULT_OFFSET,
            sort: $this->getSort($params)
        );
        $items = $this->getItems(
            $data['devices'] ?? [],
            $token,
            $this->getURL($token, $params, $keyTypeTags)
        );

        return new KeysListResult(
            count: (int) ($data['meta']['total'] ?? 0),
            items: $items
        );
    }

    /**
     * Собирает строки таблицы по списку устройств
     *
     * @param array<int, array<string, mixed>> $devices Список устройств
     * @param string $token Токен запроса
     * @param string $url URL исходного списка устройств
     * @return list<KeysListItem> Список строк таблицы ключей
     */
    private function getItems(array $devices, string $token, string $url): array {
        $items = [];

        foreach ($devices as $device) {
            $userGroups = [];
            foreach (($device['user_group'] ?? []) as $userGroup) {
                $userGroups[] = (string) ($userGroup['title'] ?? '');
            }

            $finish = 0;
            $create = 0;
            $keyValue = 0;
            foreach (($device['signals'] ?? []) as $signal) {
                if (($signal['name'] ?? '') === 'dt_create') {
                    $create = (int) ($signal['value'] ?? 0);
                }

                if (($signal['name'] ?? '') === 'dt_finish') {
                    $finish = (int) ($signal['value'] ?? 0);
                }

                if (($signal['name'] ?? '') === 'key') {
                    $keyValue = (string) ($signal['value'] ?? '');
                }
            }

            $serialNumber = (string) ($device['serialnumber'] ?? '');
            $urlDevice = $this->getURLDevice($token, $serialNumber);
            $urlLink = $this->getURLLink($urlDevice);

            $items[] = new KeysListItem(
                link: $urlLink,
                url: $url,
                urlDevice: $urlDevice,
                line: [
                    $serialNumber,
                    (string) ($device['name'] ?? ''),
                    (string) ($device['user']['userdata_fullname'] ?? ''),
                    $userGroups === [] ? '' : implode_adapter(',', $userGroups),
                    $finish,
                    $create,
                    (string) $keyValue,
                ]
            );
        }

        return $items;
    }

    /**
     * Собирает legacy URL списка устройств для ответа
     *
     * @param string $token Токен запроса
     * @param KeysListParams $params Параметры фильтрации и пагинации
     * @param string $keyTypeTags Теги типов ключей - список через запятую
     * @return string URL списка устройств
     */
    private function getURL(string $token, KeysListParams $params, string $keyTypeTags): string {
        $url = $this->getBaseUrl()
            . self::GET_DEVICES_PATH
            . "?token=$token&limit="
            . ($params->getLimit() > 0 ? $params->getLimit() : self::DEFAULT_LIMIT)
            . '&offset='
            . ($params->getOffset() > 0 ? $params->getOffset() : self::DEFAULT_OFFSET)
            . '&tag='
            . $keyTypeTags
            . '&params=users&signal_tag='
            . self::SIGNAL_TAGS;

        if ($params->getBuildingId() !== '') {
            $url .= "&buildings_id={$params->getBuildingId()}";
        }

        if ($params->getComplexId() !== '') {
            $url .= "&complex_id={$params->getComplexId()}";
        }

        if ($params->getDtEnd() !== '') {
            $url .= '&compare_signal_tag=dt_finish&compare_type=less&compare_value='
                . strtotime($params->getDtEnd() . ' 23:59:59');
        }

        if ($params->getSortBy() !== '') {
            $url .= "&sort_by={$params->getSortBy()}";
        }

        if ($params->getSortValue() !== '') {
            $url .= "&sort_value={$params->getSortValue()}";
        }

        if ($params->getSearch() !== '') {
            $url .= '&search=' . urlencode($params->getSearch());
        }

        return $url;
    }

    /**
     * Возвращает теги устройств по типам ключей
     *
     * @param string $keyTypes Идентификаторы типов ключей через запятую
     * @return array Теги устройств
     */
    private function getKeyTypeTags(string $keyTypes): array {
        $keyTypesData = \UniversalTypes::getKeyTypes($keyTypes);
        $tags = [];

        foreach ($keyTypesData as $keyTypeData) {
            $tags[] = $keyTypeData['key_type'] . '_key';
        }

        return $tags;
    }

    /**
     * Собирает URL карточки устройства
     *
     * @param string $token Токен запроса
     * @param string $serialNumber Серийный номер устройства
     * @return string URL карточки устройства
     */
    private function getURLDevice(string $token, string $serialNumber): string {

        return $this->getBaseUrl()
            . self::DEVICE_INFO_PATH
            . "?token=$token&serialnumber={$serialNumber}&mts=1";
    }

    /**
     * Собирает proxy URL карточки элемента списка
     *
     * @param string $urlDevice URL карточки устройства
     * @return string Proxy URL карточки элемента
     */
    private function getURLLink(string $urlDevice): string {

        return $this->getBaseUrl()
            . self::PROXY_PATH
            . crypt_rtsp($urlDevice)
            . self::PROXY_PAGE_SUFFIX;
    }

    /**
     * Возвращает базовый URL проекта
     *
     * @return string Базовый URL проекта
     */
    private function getBaseUrl(): string {

        return PLATFORM_URL;
    }

    /**
     * Возвращает объект сортировки или null, если сортировка не выбрана
     *
     * @param KeysListParams $params Параметры фильтрации и пагинации
     * @return object|null Объект сортировки или null
     */
    private function getSort(KeysListParams $params): ?object {
        if ($params->getSortBy() === '' && $params->getSortValue() === '') {

            return null;
        }

        return (object) [
            'by' => $params->getSortBy(),
            'order' => $params->getSortValue(),
        ];
    }
}
