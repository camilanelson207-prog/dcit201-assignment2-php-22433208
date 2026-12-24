<?php
// Camila Awurakua Nelson
// 22433208
// Question 1: Encapsulation

declare(strict_types =1);
class StudentRecord
{
    private array $scores = [];

    public function __construct(public readonly string $studentId, private string $name)
    {
        if (!preg_match('/^[0-9]{8}\z/', $this->studentId)) {
            throw new InvalidArgumentException("The Student ID has to be exactly 8 digits.");
        }
        $this->setName($name);
    }
    public function  setName(string $name): void {
        if (trim($name) === '') {
            throw new InvalidArgumentException("The name cannot be empty.");
        }
        $this->name = $name;
    }
}