<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Application;

/**
 * Хранит одну строку таблицы списка ключей в legacy-формате
 */
final class KeysListItem
{
    public function __construct(
        public readonly string $link,
        public readonly string $url,
        public readonly string $urlDevice,
        public readonly array $line
    ) {
    }

    public function toArray(): array {

        return [
            'link' => $this->link,
            'url' => $this->url,
            'url_device' => $this->urlDevice,
            'line' => $this->line,
        ];
    }
}
