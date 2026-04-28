<?php

declare(strict_types=1);

namespace Msf\Instructions\Shared\Presentation;

use API;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Отвечает за подготовку и выгрузку Excel-файла с таблицей с полученными данными
 */
class ExcelPresenter
{
    /**
     * Формирует и сразу отдает Excel-файл с данными таблицы
     *
     * @param string $page Название страницы
     * @param mixed $exportColumns Список экспортируемых колонок
     * @param array<int, array<string, mixed>> $tableHeaders Заголовки таблицы
     * @param array<int, array<string, mixed>> $tableData Строки таблицы
     */
    public function present(string $page, mixed $exportColumns, array $tableHeaders, array $tableData): void {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getDefaultStyle()->getFont()->setSize(12);
        $spreadsheet->getDefaultStyle()->getFont()->setName('arial');
        $spreadsheet->getDefaultStyle()->getNumberFormat()->setFormatCode('#');

        $sheetColumns = $this->getSheetColumns($tableHeaders, $exportColumns);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray(array_values($sheetColumns), null, 'A1');

        $row = 2;
        foreach ($tableData as $data) {
            $line = [];
            foreach ($sheetColumns as $columnIndex => $title) {
                $line[] = $data['line'][$columnIndex] ?? '';
            }

            $sheet->fromArray($line, null, 'A' . $row);
            $row++;
        }

        $sheet->getColumnDimension('A:Z')->setAutoSize(true);

        $writer = new Xlsx($spreadsheet);
        header('Content-type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename=' . ($page ?: 'response') . '.xlsx;');
        $writer->save('php://output');

        exit;
    }

    /**
     * Возвращает список колонок, которые нужно вывести в Excel, в нужном порядке
     *
     * @param array<int, array<string, mixed>> $tableHeaders Заголовки таблицы
     * @param mixed $exportColumns Выбранные для выгрузки колонки
     * @return array<int, string> Массив колонок, которые нужно выгрузить
     */
    private function getSheetColumns(array $tableHeaders, mixed $exportColumns): array {
        $exportColumns = $this->normalizeExportColumns($exportColumns);
        $this->validateExportColumns($tableHeaders, $exportColumns);

        $sheetColumns = [];
        $count_export_columns = count_adapter($exportColumns);
        foreach ($tableHeaders as $index => $header) {
            if (in_array_adapter($header['name'], $exportColumns) || $count_export_columns === 0) {
                $sheetColumns[$index] = $header['title'];
            }
        }

        return $sheetColumns;
    }

    /**
     * Приводит список колонок для экспорта к массиву строк
     *
     * @param mixed $exportColumns Выбранные для выгрузки колонки
     * @return array<int, string> Нормализованный список колонок
     */
    private function normalizeExportColumns(mixed $exportColumns): array {
        if ($exportColumns == false) {
            return [];
        }
        elseif (!is_array($exportColumns)) {
            $exportColumns = explode(',', (string) $exportColumns);
        }

        $normalizedColumns = [];
        foreach ($exportColumns as $exportColumn) {
            $exportColumn = trim((string) $exportColumn);
            if ($exportColumn !== '') {
                $normalizedColumns[] = $exportColumn;
            }
        }

        return $normalizedColumns;
    }

    /**
     * Проверяет корректность переданных колонок для экспорта
     *
     * @param array<int, array<string, mixed>> $tableHeaders Заголовки таблицы
     * @param array<int, string> $exportColumns Колонки для экспорта
     */
    private function validateExportColumns(array $tableHeaders, array $exportColumns): void {
        if (count_adapter($exportColumns) === 0) {
            return;
        }

        $availableColumns = [];
        foreach ($tableHeaders as $header) {
            $availableColumns[] = $header['name'];
        }

        $invalidColumns = array_values(array_diff($exportColumns, $availableColumns));
        if (count_adapter($invalidColumns) > 0) {
            API::invalidRequestParams('Переданы некорректные колонки для экспорта: ' . implode(', ', $invalidColumns));
        }
    }
}
