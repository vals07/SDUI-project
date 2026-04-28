<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Builder;

use Msf\Instructions\Shared\Page\Component\TopElement\AbstractTopElement;

/**
 * Собирает верхние элементы страницы
 */
final class TopElementsBuilder
{
    private array $elements = [];

    /**
     * Добавляет верхний элемент в набор
     *
     * @param AbstractTopElement $element Верхний элемент страницы
     * @return self Текущий builder
     */
    public function addElement(AbstractTopElement $element): self {
        $this->elements[] = $element->build();

        return $this;
    }

    /**
     * Возвращает собранные верхние элементы
     *
     * @return list<array<string, mixed>> Верхние элементы страницы
     */
    public function build(): array {

        return $this->elements;
    }
}
