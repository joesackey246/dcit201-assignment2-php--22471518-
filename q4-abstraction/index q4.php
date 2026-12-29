<?php
// Name: Joseph Sackey | Student ID: 22471518 | Question 4
declare(strict_types=1);

require 'exporters.php';

$rows = [
    ['ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '10000003', 'Name' => 'Esi Owusu', 'Score' => 64],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-28'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28'),
];
foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try { new ReportExporter('Test', '2026-12-28'); }
catch (Error $e) { echo 'Caught: ' . $e->getMessage() . PHP_EOL; }
