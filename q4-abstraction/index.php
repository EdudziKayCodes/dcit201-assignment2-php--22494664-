<?php
// Name: KUAGBEDZI EDUDZI KOFI | Student ID: 22494664 | Question 4
declare(strict_types=1);

require __DIR__ . '/Reports.php';

chdir(__DIR__);

$rows = [
    ['Student ID' => '12345678', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '23456789', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '34567890', 'Name' => 'Esi Owusu', 'Score' => 64],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-26'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-26'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Test', '2026-12-26');
} catch (Error $e) {
    echo "Rejected: {$e->getMessage()}\n";
}
