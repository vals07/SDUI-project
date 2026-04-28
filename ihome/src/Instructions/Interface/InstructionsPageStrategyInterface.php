<?php

declare(strict_types=1);

namespace Msf\Instructions\Interface;

/**
 * Описывает стратегию построения ответов для страницы фабрики
 */
interface InstructionsPageStrategyInterface
{
    /**
     * Строит ответ для ручки instructions
     *
     * @param string $token Токен запроса
     * @return array<string, mixed> Готовый legacy-ответ для ручки instructions
     */
    public function buildInstructionsResponse(string $token): array;

    /**
     * Строит ответ для ручки get-table
     *
     * @param string $token Токен запроса
     * @return array<string, mixed> Готовый legacy-ответ для ручки get-table
     */
    public function buildGetTableResponse(string $token): array;
}
