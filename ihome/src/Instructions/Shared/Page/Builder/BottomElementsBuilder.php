<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Builder;

use Msf\Instructions\Shared\Page\Component\BottomElement\AbstractBottomElement;

/**
 * Собирает нижние элементы страницы
 */
final class BottomElementsBuilder
{
    private array $elements = [];

    /**
     * Добавляет нижний элемент в набор
     *
     * @param AbstractBottomElement $element Нижний элемент страницы
     * @return self Текущий builder
     */
    public function addElement(AbstractBottomElement $element): self {
        $this->elements[] = $element->build();

        return $this;
    }

    /**
     * Возвращает собранные нижние элементы
     *
     * @return list<array<string, mixed>> Нижние элементы страницы
     */
    public function build(): array {

        return $this->elements;
    }
}
