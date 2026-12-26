<?php
declare(strict_types=1);

/*
Name: Christabel Naa Dedei Tagoe
Student ID: 22469764
Question: 4 - Abstraction
*/

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_map(
            fn($value) => (string) $value,
            $row
        ));
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
