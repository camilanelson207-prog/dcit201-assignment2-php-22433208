<?php
// Camila Awurakua Nelson
// 22433208
// Question 4: Abstraction

declare(strict_types=1);

require_once __DIR__ .'/Exportable.php';
require_once __DIR__ .'/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct( protected string $title, protected string $date) {}

    abstract protected function formatHeader(array $columns) : string;
    abstract protected function formatRow(array $row) : string;

    final public function formatFooter(int $count): string {

        return PHP_EOL . "Number of Records: $count. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $firstRow = $rows[0] ?? [];
        $columns = array_keys($firstRow);
        $report = $this->formatHeader($columns) .PHP_EOL;

        foreach($rows as $row) {
            $report = $report . $this->formatRow($row) . PHP_EOL;
        }

        $count = count($rows);
        $report = $report . $this->formatFooter($count);

        return $report;
    }

}