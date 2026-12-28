<?php
declare(strict_types=1);

// Name: Klenam Amegah
// Student ID: 22443822
// Question: Q4 - Abstraction

require_once 'Exportable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';

    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $path = "output/{$basename}." . $e->getFileExtension();
    file_put_contents(__DIR__ . '/' . $path, $e->export($rows));

    return $path;
}

$rows = [
    ['StudentID' => '10987654', 'Name' => 'Ama Mensah', 'Score' => 88],
    ['StudentID' => '10987655', 'Name' => 'Kwame Boateng', 'Score' => 74],
    ['StudentID' => '10987656', 'Name' => 'Efua Asante', 'Score' => 91],
];

$csvExporter = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$mdExporter  = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');

echo "=== Q4: Report Exporters ===\n\n";

echo "--- CSV Export ---\n";
echo $csvExporter->export($rows) . "\n\n";

echo "--- Markdown Export ---\n";
echo $mdExporter->export($rows) . "\n\n";

$csvPath = saveReport($csvExporter, $rows, 'lab_scores');
$mdPath  = saveReport($mdExporter, $rows, 'lab_scores');

echo "Saved CSV report to: {$csvPath}\n";
echo "Saved Markdown report to: {$mdPath}\n\n";

try {
    $exporter = new ReportExporter('Test Report', '2026-12-28');
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter: " . $e->getMessage() . "\n";
}
