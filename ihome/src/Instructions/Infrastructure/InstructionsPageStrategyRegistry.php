<?php

declare(strict_types=1);

namespace Msf\Instructions\Infrastructure;

use Msf\Instructions\Interface\InstructionsPageStrategyInterface;
use Msf\Instructions\Interface\InstructionsPageStrategyRegistryInterface;
use Msf\Instructions\Keys\Infrastructure\KeysPageStrategy;
use Msf\Instructions\Keys\ListPage\Infrastructure\KeysListParamsBuilder;

/**
 * Хранит набор доступных стратегий страниц новой реализации
 */
final class InstructionsPageStrategyRegistry implements InstructionsPageStrategyRegistryInterface
{
    /**
     * @var array<string, InstructionsPageStrategyInterface>
     */
    private array $strategies;

    public function __construct() {
        $this->strategies = [
            'keys' => new KeysPageStrategy(
                new KeysListParamsBuilder()
            ),
        ];
    }

    /**
     * Возвращает стратегию для страницы или null, если страница ещё не переведена
     *
     * @param string $page Имя страницы фабрики
     * @return InstructionsPageStrategyInterface|null Стратегия страницы или null
     */
    public function get(string $page): ?InstructionsPageStrategyInterface {

        return $this->strategies[$page] ?? null;
    }
}
