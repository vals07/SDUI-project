<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\BottomElement;

use Msf\Instructions\Shared\Page\Component\InnerControl\AbstractInnerControl;

/**
 * Описывает базовый нижний элемент страницы
 */
abstract class AbstractBottomElement
{
    public function __construct(
        private readonly int $id,
        private readonly string $name,
        private readonly string $title,
        private readonly AbstractInnerControl $control
    ) {
    }

    /**
     * Возвращает состояние элемента
     *
     * @return array<string, mixed> Состояние элемента
     */
    protected function buildState(): array {

        return [
            'value' => '',
        ];
    }

    /**
     * Возвращает список значений элемента
     *
     * @return list<array<string, mixed>>|null Список значений элемента
     */
    protected function buildList(): ?array {

        return null;
    }

    /**
     * Собирает нижний элемент в legacy-формате
     *
     * @return array<string, mixed> Нижний элемент в legacy-формате
     */
    public function build(): array {
        $element = [
            'id' => $this->id,
            'name' => $this->name,
            'label' => [
                'title' => $this->title,
            ],
            'control' => $this->control->build(),
            'state' => $this->buildState(),
        ];

        $list = $this->buildList();
        if ($list !== null) {
            $element['list'] = $list;
        }

        return $element;
    }
}
