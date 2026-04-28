<?php

declare(strict_types=1);

namespace Msf\Instructions\Interface;

/**
 * Описывает реестр стратегий страниц фабрики
 */
interface InstructionsPageStrategyRegistryInterface
{
    /**
     * Возвращает стратегию для страницы или null, если страница ещё не переведена
     *
     * @param string $page Имя страницы фабрики
     * @return InstructionsPageStrategyInterface|null Стратегия страницы или null
     */
    public function get(string $page): ?InstructionsPageStrategyInterface;
}
