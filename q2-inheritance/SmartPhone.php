<?php
// Camila Awurakua Nelson
// 22433208
// Question 2: Inheritance

declare(strict_types=1);

require_once __DIR__ . '/ElectronicItem.php';
class SmartPhone extends ElectronicItem
{
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageSize)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", {$this->storageSize} GB Storage";
    }

}