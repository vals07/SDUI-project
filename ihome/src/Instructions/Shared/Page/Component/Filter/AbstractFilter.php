<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\Filter;

use Msf\Instructions\Shared\Page\Component\InnerControl\AbstractInnerControl;

/**
 * Описывает базовый фильтр страницы
 */
abstract class AbstractFilter
{
    public function __construct(
        private readonly int $id,
        private readonly string $name,
        private readonly string $title,
        private readonly AbstractInnerControl $control
    ) {
    }

    /**
     * Возвращает состояние фильтра
     *
     * @return array<string, mixed> Состояние фильтра
     */
    abstract protected function buildState(): array;

    /**
     * Возвращает родительский фильтр
     *
     * @return array<string, mixed>|null Родительский фильтр
     */
    protected function buildParent(): ?array {

        return null;
    }

    /**
     * Возвращает список значений фильтра
     *
     * @return list<array<string, mixed>>|null Список значений фильтра
     */
    protected function buildList(): ?array {

        return null;
    }

    /**
     * Возвращает обязательность фильтра
     *
     * @return bool Признак обязательности фильтра
     */
    protected function isRequired(): bool {

        return false;
    }

    /**
     * Возвращает текст обязательности фильтра
     *
     * @return string|null Текст обязательности фильтра
     */
    protected function getRequiredTitle(): ?string {

        return null;
    }

    /**
     * Возвращает признак скрытости фильтра
     *
     * @return bool Признак скрытости фильтра
     */
    protected function isInvisible(): bool {

        return false;
    }

    /**
     * Возвращает ограничения фильтра
     *
     * @return array<string, mixed>|null Ограничения фильтра
     */
    protected function getBounds(): ?array {

        return null;
    }

    /**
     * Возвращает новые ограничения фильтра
     *
     * @return array<string, mixed>|null Новые ограничения фильтра
     */
    protected function getBoundsNew(): ?array {

        return null;
    }

    /**
     * Собирает фильтр в legacy-формате
     *
     * @return array<string, mixed> Фильтр в legacy-формате
     */
    public function build(): array {
        $filter = [
            'id' => $this->id,
            'name' => $this->name,
            'label' => [
                'title' => $this->title,
            ],
            'control' => $this->control->build(),
            'state' => $this->buildState(),
        ];

        $parent = $this->buildParent();
        if ($parent !== null) {
            $filter['parent'] = $parent;
        }

        $list = $this->buildList();
        if ($list !== null) {
            $filter['list'] = $list;
        }

        if ($this->isRequired()) {
            $filter['required'] = true;
        }

        $requiredTitle = $this->getRequiredTitle();
        if ($requiredTitle !== null) {
            $filter['required_title'] = $requiredTitle;
        }

        if ($this->isInvisible()) {
            $filter['invisible'] = true;
        }

        $bounds = $this->getBounds();
        if ($bounds !== null) {
            $filter['bounds'] = $bounds;
        }

        $boundsNew = $this->getBoundsNew();
        if ($boundsNew !== null) {
            $filter['bounds_new'] = $boundsNew;
        }

        return $filter;
    }
}
