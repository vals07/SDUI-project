<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\Infrastructure;

use API;
use Msf\Instructions\Interface\InstructionsPageStrategyInterface;
use Msf\Instructions\Keys\ListPage\Infrastructure\KeysListQueryHandler;
use Msf\Instructions\Keys\ListPage\Infrastructure\KeysPageFactory;
use Msf\Instructions\Keys\ListPage\Infrastructure\KeysListParamsBuilderInterface;
use Msf\Instructions\Keys\ListPage\Infrastructure\KeysListQueryHandlerInterface;
use Msf\Instructions\Keys\ListPage\Presentation\KeysGetTablePresenter;
use Msf\Instructions\Keys\ListPage\Presentation\KeysGetTablePresenterInterface;
use Msf\Instructions\Keys\ListPage\Presentation\KeysInstructionsPresenter;
use Msf\Instructions\Keys\ListPage\Presentation\KeysInstructionsPresenterInterface;
use Msf\Instructions\Shared\Presentation\ExcelPresenter;

/**
 * Реализует новую стратегию страницы keys с fallback на legacy-контракт
 */
final class KeysPageStrategy implements InstructionsPageStrategyInterface
{
    private readonly ExcelPresenter $excelPresenter;
    private readonly KeysListQueryHandlerInterface $queryHandler;
    private readonly KeysInstructionsPresenterInterface $instructionsPresenter;
    private readonly KeysGetTablePresenterInterface $getTablePresenter;

    public function __construct(
        private readonly KeysListParamsBuilderInterface $paramsBuilder
    ) {
        $this->excelPresenter = new ExcelPresenter();
        $this->queryHandler = new KeysListQueryHandler();
        $this->instructionsPresenter = new KeysInstructionsPresenter();
        $this->getTablePresenter = new KeysGetTablePresenter();
    }

    /**
     * Строит ответ для ручки instructions страницы keys
     *
     * @param string $token Токен запроса
     * @return array<string, mixed> Готовый legacy-ответ для ручки instructions
     */
    public function buildInstructionsResponse(string $token): array {
        $params = $this->paramsBuilder->build();
        $result = $this->queryHandler->handle($token, $params);
        $pageFactory = new KeysPageFactory($token);
        $tableMeta = $pageFactory->createTableMeta();
        $resultData = $this->instructionsPresenter->present(
            $pageFactory->createPageTitle(),
            $tableMeta,
            $pageFactory->createMainFilters(),
            $pageFactory->createTopControls(),
            $pageFactory->createBottomControls(),
            $result,
            $params->getWithTableData()
        );

        if ($params->getExport()) {
            $this->excelPresenter->present(
                'keys',
                getparam('export_columns'),
                $tableMeta,
                $resultData['table']['data'] ?? []
            );
        }

        return $resultData;
    }

    /**
     * Строит ответ для ручки get-table страницы keys
     *
     * @param string $token Токен запроса
     * @return array<string, mixed> Готовый legacy-ответ для ручки get-table
     */
    public function buildGetTableResponse(string $token): array {
        $params = $this->paramsBuilder->build();
        $result = $this->queryHandler->handle($token, $params);
        $resultData = $this->getTablePresenter->present($result);

        if ($params->getExport()) {
            $pageFactory = new KeysPageFactory($token);

            $this->excelPresenter->present(
                'keys',
                getparam('export_columns'),
                $pageFactory->createTableMeta(),
                $resultData['table']['data'] ?? []
            );
        }

        return $resultData;
    }
}
