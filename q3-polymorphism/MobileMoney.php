<?php
// Camila Awurakua Nelson
// 22433208
// Question 3: Polymorphism

declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private  string $phone) {

        if(!preg_match('/^0[0-9]{9}\z/', $this->phone)) {
            throw new InvalidArgumentException("Phone number must be 10 digits and must start with 0");
        }

    }

    public function getFee(float $amount): float {
        return $amount * 0.01;
    }

    public function getName(): string
    {
        return "{$this->network->value} Mobile Money";
    }

}