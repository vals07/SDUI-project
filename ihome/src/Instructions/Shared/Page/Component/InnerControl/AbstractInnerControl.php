<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Page\Component\InnerControl;

/**
 * Описывает базовый вложенный контрол
 */
abstract class AbstractInnerControl
{
    public function __construct(
        private readonly string $type,
        private readonly ?string $url = null,
        private readonly ?string $urlData = null,
        private readonly ?string $dopParams = null,
        private readonly ?string $urlSelect = null
    ) {
    }

    /**
     * Собирает контрол в legacy-формате
     *
     * @return array<string, mixed> Контрол в legacy-формате
     */
    public function build(): array {
        $control = [
            'type' => $this->type,
        ];

        if ($this->url !== null) {
            $control['url'] = $this->url;
        }

        if ($this->urlData !== null) {
            $control['urldata'] = $this->urlData;
        }

        if ($this->dopParams !== null) {
            $control['dop_params'] = $this->dopParams;
        }

        if ($this->urlSelect !== null) {
            $control['url_select'] = $this->urlSelect;
        }

        return $control;
    }
}
