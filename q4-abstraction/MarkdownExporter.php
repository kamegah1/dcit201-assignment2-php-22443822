<?php
declare(strict_types=1);

// Name: Klenam Amegah
// Student ID: 22443822
// Question: Q4 - Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return "# {$this->title}" . PHP_EOL . PHP_EOL . $header . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_values($row)) . ' |';
    }
}
