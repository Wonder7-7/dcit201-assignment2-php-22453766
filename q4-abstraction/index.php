<?php
declare(strict_types=1);
// Name: Steve Donkor Hark, Student ID: 22453766, Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Name' => 'Ama Mensah',  'Lab 1' => 85, 'Lab 2' => 78],
    ['Name' => 'Kofi Boateng', 'Lab 1' => 67, 'Lab 2' => 72],
    ['Name' => 'Esi Owusu',   'Lab 1' => 91, 'Lab 2' => 88],
];

$exporters = [
    new CsvExporter('Lab Scores', date('Y-m-d')),
    new MarkdownExporter('Lab Scores', date('Y-m-d')),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    $path = saveReport($exporter, $rows, 'scores');
    echo "Saved: output/" . basename($path) . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Test', date('Y-m-d'));
} catch (Error $e) {
    echo "Rejected: " . $e->getMessage() . PHP_EOL;
}