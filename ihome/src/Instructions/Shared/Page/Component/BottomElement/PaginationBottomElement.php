<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\BottomElement;

use Msf\Instructions\Shared\Page\Component\InnerControl\ListControl;

/**
 * Описывает нижний элемент пагинации
 */
final class PaginationBottomElement extends AbstractBottomElement
{
    public function __construct() {
        parent::__construct(1, 'pagination', 'Записей на странице', new ListControl());
    }

    /**
     * Возвращает состояние элемента
     *
     * @return array<string, mixed> Состояние элемента
     */
    protected function buildState(): array {

        return [
            'value' => '50',
        ];
    }

    /**
     * Возвращает список значений элемента
     *
     * @return list<array<string, mixed>> Список значений элемента
     */
    protected function buildList(): ?array {

        return [
            [
                'id' => 25,
                'title' => '25',
            ],
            [
                'id' => 50,
                'title' => '50',
            ],
            [
                'id' => 100,
                'title' => '100',
            ],
            [
                'id' => 500,
                'title' => '500',
            ],
        ];
    }
}
