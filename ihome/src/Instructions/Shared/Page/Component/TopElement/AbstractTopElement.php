<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\TopElement;

use Msf\Instructions\Shared\Page\Component\InnerControl\AbstractInnerControl;

/**
 * Описывает базовый верхний элемент страницы
 */
abstract class AbstractTopElement
{
    public function __construct(
        private readonly int $id,
        private readonly string $name,
        private readonly string $title,
        private readonly AbstractInnerControl $control,
        private readonly string $position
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
     * Собирает верхний элемент в legacy-формате
     *
     * @return array<string, mixed> Верхний элемент в legacy-формате
     */
    public function build(): array {

        return [
            'id' => $this->id,
            'name' => $this->name,
            'label' => [
                'title' => $this->title,
            ],
            'control' => $this->control->build(),
            'state' => $this->buildState(),
            'position' => $this->position,
        ];
    }
}
