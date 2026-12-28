<?php
declare(strict_types=1);
//Name: Steve Donkor Hark, Student ID: 22453766, Question 4
require_once __DIR__ . '/ReportExporter.php';
class CsvExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }
    public function formatRow(array $row): string
    {
        return implode(',', $row);
    }
    public function getFileExtension(): string
    {
        return 'csv';
    }
}
