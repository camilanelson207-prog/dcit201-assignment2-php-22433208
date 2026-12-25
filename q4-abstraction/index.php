<?php
// Camila Awurakua Nelson
// 22433208
// Question 4: Abstraction

declare(strict_types=1);

require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/CsvExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if(!is_dir("output")){
        mkdir("output");
    }

    $extension = $e->getFileExtension();
    $path = "output/" . $basename . "." . $extension;

    $report = $e->export($rows);
    file_put_contents($path, $report);

    return $path;

}

$rows = [
    ["ID" => "10293754","Name" => "Mariama Abdullah", "Score" => 90],
    ["ID" => "20638624","Name" => "Sedenam Aponsah", "Score" => 76],
    ["ID" => "10835287","Name" => "David Richards", "Score" => 30],
    ["ID" => "20198357","Name" => "Kristen Bell", "Score" => 50],
];

$csv = new CsvExporter("Quiz 3 Scores", "2026-12-25");
$markdown = new MarkdownExporter("Quiz 3 Scores", "2026-12-25");

echo $csv->export($rows) . PHP_EOL;
echo $markdown->export($rows) . PHP_EOL;

echo "Saved: " .saveReport($csv, $rows, "Quiz 3 Scores") . PHP_EOL;
echo "Saved: " .saveReport($markdown, $rows, "Quiz 3 Scores") . PHP_EOL;

try {
    new ReportExporter("Quiz 3 Scores", "2026-12-15");
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}