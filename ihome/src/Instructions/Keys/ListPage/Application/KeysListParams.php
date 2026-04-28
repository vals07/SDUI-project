<?php

declare(strict_types=1);

namespace Msf\Instructions\Keys\ListPage\Application;

use Msf\Instructions\Interface\ParamsInterface;

/**
 * Хранит параметры фильтрации и пагинации для страницы Ключи доступа
 */
final class KeysListParams implements ParamsInterface
{
    private string $buildingId = '';
    private string $complexId = '';
    private string $dtEnd = '';
    private string $keyTypes = '';
    private int $limit = 0;
    private int $offset = 0;
    private string $sortBy = '';
    private string $sortValue = '';
    private string $search = '';
    private bool $withData = false;
    private bool $withTableData = false;
    private bool $export = false;

    public function setBuildingId(string $buildingId): self {
        $this->buildingId = $buildingId;

        return $this;
    }

    public function getBuildingId(): string {
        return $this->buildingId;
    }

    public function setComplexId(string $complexId): self {
        $this->complexId = $complexId;

        return $this;
    }

    public function getComplexId(): string {
        return $this->complexId;
    }

    public function setDtEnd(string $dtEnd): self {
        $this->dtEnd = $dtEnd;

        return $this;
    }

    public function getDtEnd(): string {
        return $this->dtEnd;
    }

    public function setKeyTypes(string $keyTypes): self {
        $this->keyTypes = $keyTypes;

        return $this;
    }

    public function getKeyTypes(): string {
        return $this->keyTypes;
    }

    public function setLimit(int $limit): self {
        $this->limit = $limit;

        return $this;
    }

    public function getLimit(): int {
        return $this->limit;
    }

    public function setOffset(int $offset): self {
        $this->offset = $offset;

        return $this;
    }

    public function getOffset(): int {
        return $this->offset;
    }

    public function setSortBy(string $sortBy): self {
        $this->sortBy = $sortBy;

        return $this;
    }

    public function getSortBy(): string {
        return $this->sortBy;
    }

    public function setSortValue(string $sortValue): self {
        $this->sortValue = $sortValue;

        return $this;
    }

    public function getSortValue(): string {
        return $this->sortValue;
    }

    public function setSearch(string $search): self {
        $this->search = $search;

        return $this;
    }

    public function getSearch(): string {
        return $this->search;
    }

    public function setWithData(bool $withData): self {
        $this->withData = $withData;        

        return $this;
    }

    public function getWithData(): bool {
        return $this->withData;
    }

    public function setWithTableData(): self {
        $this->withTableData = $this->withData || $this->export;

        return $this;
    }

    public function getWithTableData(): bool {
        return $this->withTableData;
    }

    public function setExport(bool $export): self {
        $this->export = $export;

        return $this;
    }

    public function getExport(): bool {
        return $this->export;
    }

    public function toArray(): array {

        return [
            'building_id' => $this->buildingId,
            'complex_id' => $this->complexId,
            'dt_end' => $this->dtEnd,
            'key_types' => $this->keyTypes,
            'limit' => $this->limit,
            'offset' => $this->offset,
            'sort_by' => $this->sortBy,
            'sort_value' => $this->sortValue,
            'search' => $this->search,
            'with_data' => $this->withData,
            'with_table_data' => $this->withTableData,
            'export' => $this->export,
        ];
    }
}
