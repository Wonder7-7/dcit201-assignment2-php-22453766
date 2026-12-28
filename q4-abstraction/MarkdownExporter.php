<?php
declare(strict_types=1);
// Name: Steve Donkor Hark, Student ID: 22453766, Question 4

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function formatHeader(array $columns): string
    {
        return "# {$this->title}" . PHP_EOL . PHP_EOL
            . '| ' . implode(' | ', $columns) . ' |' . PHP_EOL
            . '|' . str_repeat(' --- |', count($columns));
    }

    public function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    public function formatFooter(int $count): string
    {
        return PHP_EOL . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}