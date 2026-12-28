<?php
declare(strict_types=1);
// Name: Steve Donkor Hark, Student ID: 22453766, Question 4

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract public function formatHeader(array $columns): string;
    abstract public function formatRow(array $row): string;

    public function formatFooter(int $count): string
    {
        return "Records: {$count}. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $lines = [$this->formatHeader(array_keys($rows[0] ?? []))];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}