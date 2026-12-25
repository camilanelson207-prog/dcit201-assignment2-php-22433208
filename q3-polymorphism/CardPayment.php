<?php
// Camila Awurakua Nelson
// 22433208
// Question 3: Polymorphism

declare(strict_types=1);

require_once  __DIR__ . '/PaymentMethod.php';
class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber){}

    public function getName(): string
    {
        return "Card Ending" . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }

}