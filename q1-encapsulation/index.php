<?php
// Camila Awurakua Nelson
// 22433208
// Question 1: Encapsulation

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord("22543927", "Justine Amponsah");
echo $record->getName() . PHP_EOL;
echo "Average with no scores: " . $record->getAverage() . PHP_EOL;

echo ($record->addScore("DCIT 207",  90) ? "Added" : "Rejected") . PHP_EOL;
echo ($record->addScore("DCIT 203", 85.5) ? "Added" : "Rejected") . PHP_EOL;
echo ($record->addScore("DCIT 201",95.5) ? "Added" : "Rejected") . PHP_EOL;
echo($record->addScore("MATH 223", 150) ? "Added" : "Rejected") . PHP_EOL;
echo ($record->addScore("dcc211",70) ? "Added" : "Rejected") . PHP_EOL;
echo ($record->addScore("DCIT 209",85) ? "Added" : "Rejected") . PHP_EOL;
echo ($record->addScore("DCIT 209",85) ? "Added" : "Rejected") . PHP_EOL;

echo "Courses: " . $record->getCourseCount() . PHP_EOL;
echo "Average: " . $record->getAverage() . PHP_EOL;

echo "DCIT 207 Grade: " . $record->getGrade("DCIT 207") .PHP_EOL;
echo "DCIT 203 Grade: " . $record->getGrade("DCIT 203") .PHP_EOL;
echo "DCIT 201 Grade: " . $record->getGrade("DCIT 201") . PHP_EOL;
echo "MATH 223 Grade: " . $record->getGrade("MATH 223") . PHP_EOL;

try {
    $record->setName("");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = "22564234";
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}