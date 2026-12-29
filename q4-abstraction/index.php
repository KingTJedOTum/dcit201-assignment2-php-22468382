<?php
// Name: King Tei Jedidiah Otum | Student ID: 22468382 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

$rows = [
    ["ID" => "10000001", "Name" => "Ama", "Score" => 85],
    ["ID" => "10000002", "Name" => "Kofi", "Score" => 72],
    ["ID" => "10000003", "Name" => "Esi", "Score" => 91],
];

$exporters = [
    new CsvExporter("Lab Scores", "2026-12-29"),
    new MarkdownExporter("Lab Scores", "2026-12-29"),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo "Saved to " . saveReport($exporter, $rows, "lab-scores") . "\n\n";
}

try {
    new ReportExporter("Lab Scores", "2026-12-29");
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
