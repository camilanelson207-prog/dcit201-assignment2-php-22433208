<?php
// Camila Awurakua Nelson
// 22433208
// Question 4: Abstraction

declare(strict_types=1);

require_once __DIR__ .'/ReportExporter.php';
class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $names = "| " . implode(" |", $columns) . " | ";
        $line = str_repeat("| --- ", count($columns)) . "|";

        return "#{$this->title}\n\n$names\n$line";
    }

    protected function formatRow(array $row): string
    {
      return "| " . implode(" | ", $row) . "|";
    }

    public function getFileExtension(): string
    {
        return "md";
    }

}