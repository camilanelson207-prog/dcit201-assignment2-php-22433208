<?php
// Camila Awurakua
// 22433208
// Question 3: Polymorphism

declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once  __DIR__ . '/PaymentMethod.php';
class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName){}

    public function  getName(): string
    {
        return "Bank Transfer ({$this->bankName})";

    }
    public function getFee(float $amount): float
    {
        return 3.50;
    }

}