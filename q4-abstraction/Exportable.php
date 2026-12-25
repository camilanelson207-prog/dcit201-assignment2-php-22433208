<?php
// Camila Awurakua Nelson
// 22433208
// Question 4: Abstraction

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;

}