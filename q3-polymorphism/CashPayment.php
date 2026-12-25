<?php
// Camila Awurakua Nelson
// 22433208
// Question 3: Polymorphism

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';
class CashPayment implements PaymentMethod
{
    public function getFee(float $amount): float
    {
        return 0.0;
    }

    public function getName(): string
    {
        return "Cash";
    }

}