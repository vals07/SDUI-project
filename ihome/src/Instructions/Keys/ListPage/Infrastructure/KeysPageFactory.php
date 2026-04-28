<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Infrastructure;

use Msf\Instructions\Interface\InstructionsPageFactoryInterface;
use Msf\Instructions\Keys\ListPage\Component\Column\AccessGroupColumn;
use Msf\Instructions\Keys\ListPage\Component\Column\DtCreateColumn;
use Msf\Instructions\Keys\ListPage\Component\Column\DtEndColumn;
use Msf\Instructions\Keys\ListPage\Component\Column\FullnameColumn;
use Msf\Instructions\Keys\ListPage\Component\Column\KeyValueColumn;
use Msf\Instructions\Keys\ListPage\Component\Filter\DtEndFilter;
use Msf\Instructions\Keys\ListPage\Component\Filter\KeyTypesFilter;
use Msf\Instructions\Shared\Page\Builder\BottomElementsBuilder;
use Msf\Instructions\Shared\Page\Builder\ColumnsBuilder;
use Msf\Instructions\Shared\Page\Builder\FiltersBuilder;
use Msf\Instructions\Shared\Page\Builder\TopElementsBuilder;
use Msf\Instructions\Shared\Page\Component\BottomElement\PaginationBottomElement;
use Msf\Instructions\Shared\Page\Component\Column\IdColumn;
use Msf\Instructions\Shared\Page\Component\Column\TitleColumn;
use Msf\Instructions\Shared\Page\Component\Filter\ApplyButton;
use Msf\Instructions\Shared\Page\Component\Filter\BuildingFilter;
use Msf\Instructions\Shared\Page\Component\Filter\CancelButton;
use Msf\Instructions\Shared\Page\Component\Filter\ComplexFilter;
use Msf\Instructions\Shared\Page\Component\TopElement\AddEntityTopElement;
use Msf\Instructions\Shared\Page\Component\TopElement\SearchTopElement;
use Msf\Instructions\Shared\Page\Component\TopElement\ShowFilterTopElement;

/**
 * Собирает части страницы keys из shared и keys-специфичных компонентов
 */
final class KeysPageFactory implements InstructionsPageFactoryInterface
{
    private const PAGE = 'keys';

    public function __construct(
        private readonly string $token
    ) {
    }

    /**
     * Возвращает заголовок страницы
     *
     * @return string Заголовок страницы
     */
    public function createPageTitle(): string {

        return 'Электронные ключи';
    }

    /**
     * Возвращает метаописание колонок таблицы
     *
     * @return list<array<string, mixed>> Описание колонок таблицы
     */
    public function createTableMeta(): array {
        $builder = new ColumnsBuilder();

        $builder
            ->addColumn(new IdColumn())
            ->addColumn(new TitleColumn())
            ->addColumn(new FullnameColumn())
            ->addColumn(new AccessGroupColumn())
            ->addColumn(new DtEndColumn())
            ->addColumn(new DtCreateColumn())
            ->addColumn(new KeyValueColumn());

        return $builder->build();
    }

    /**
     * Возвращает основные фильтры страницы
     *
     * @return list<array<string, mixed>> Список основных фильтров
     */
    public function createMainFilters(): array {
        $builder = new FiltersBuilder();

        $builder
            ->addFilter(new KeyTypesFilter($this->getFilterUrl('key_types')))
            ->addFilter(new DtEndFilter())
            ->addFilter(new ComplexFilter($this->getFilterUrl('complex_id')))
            ->addFilter(new BuildingFilter($this->getFilterUrl('building_id')))
            ->addFilter(new ApplyButton())
            ->addFilter(new CancelButton());

        return $builder->build();
    }

    /**
     * Возвращает верхние элементы управления страницы
     *
     * @return list<array<string, mixed>> Список верхних элементов управления
     */
    public function createTopControls(): array {
        $builder = new TopElementsBuilder();

        $builder
            ->addElement(new ShowFilterTopElement())
            ->addElement(new SearchTopElement())
            ->addElement(new AddEntityTopElement($this->getAddEntityUrl()));

        return $builder->build();
    }

    /**
     * Возвращает нижние элементы управления страницы
     *
     * @return list<array<string, mixed>> Список нижних элементов управления
     */
    public function createBottomControls(): array {
        $builder = new BottomElementsBuilder();

        $builder->addElement(new PaginationBottomElement());

        return $builder->build();
    }

    /**
     * Возвращает URL источника данных фильтра
     *
     * @param string $type Тип фильтра
     * @return string URL источника данных фильтра
     */
    private function getFilterUrl(string $type): string {

        if ($type === 'building_id') {

            return BASE_URL . '/api/interface/get_signal/?signal=building_id&token=' . $this->token;
        }

        $json = [
            'type' => $type,
            'token' => $this->token,
            'rand' => rand(0, 100000000000000),
            'dt' => time(),
            'page' => self::PAGE,
        ];

        return BASE_URL . '/api/interface/query/' . crypt_rtsp(json_encode($json)) . '/';
    }

    /**
     * Возвращает URL для верхнего элемента добавления сущности
     *
     * @return string URL добавления сущности
     */
    private function getAddEntityUrl(): string {

        return BASE_URL . '/api/interface/get_add_signals/?page=' . self::PAGE . '&token=' . $this->token;
    }
}
