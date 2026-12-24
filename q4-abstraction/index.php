<?php
// Name: Kleku Jeffrey | Student ID: 22451517 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

chdir(__DIR__); // keep the output folder inside this question's folder

$rows = [
    ['Student ID' => '22451517', 'Name' => 'Kleku Jeffrey', 'Score' => 85],
    ['Student ID' => '22438264', 'Name' => 'Ama Mensah', 'Score' => 78],
    ['Student ID' => '22419573', 'Name' => 'Kofi Boateng', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-24'),
    new MarkdownExporter('Lab Scores', '2026-12-24'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Lab Scores', '2026-12-24');
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
