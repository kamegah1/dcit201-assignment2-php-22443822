<?php
declare(strict_types=1);

// Name: Klenam Amegah
// Student ID: 22443822
// Question: Q4 - Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total records: {$count} | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (count($rows) === 0) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines);
    }
}
