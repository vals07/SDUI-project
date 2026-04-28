<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\Column;

/**
 * Описывает базовую колонку таблицы
 */
abstract class AbstractColumn
{
    public function __construct(
        private readonly string $name,
        private readonly string $title,
        private readonly string $type = 'text',
        private readonly bool $hide = false,
        private readonly bool $hideOnLoad = false,
        private readonly bool $sort = true
    ) {
    }

    /**
     * Собирает колонку в legacy-формате
     *
     * @return array<string, mixed> Колонка в legacy-формате
     */
    public function build(): array {

        return [
            'hide_on_load' => $this->hideOnLoad,
            'hide' => $this->hide,
            'sort' => $this->sort,
            'name' => $this->name,
            'title' => $this->title,
            'type' => $this->type,
        ];
    }
}
