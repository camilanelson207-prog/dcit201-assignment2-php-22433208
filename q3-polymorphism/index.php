<?php
// Camila Awurakua Nelson
// 22433208
// Question 3: Polymorphism

declare(strict_types=1);

require_once  __DIR__ . '/MobileMoney.php';
require_once  __DIR__ . '/CardPayment.php';
require_once  __DIR__ . '/CashPayment.php';
require_once  __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method,float $amount): string {

    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    $name = $method->getName();

    return "Amount: GHS " .$amount
    . " | Method: " . $name
    . " | Fee: GHS " . $fee
    . " | Total: GHS " . $total;
}

$methods = [
    new MobileMoney(Network::Telecel, "0209657734"),
    new CardPayment("5419849999999999"),
    new CashPayment(),
    new BankTransfer("ABSA Bank")
];

$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, 200) . PHP_EOL;
        $totalFees += $method->getFee(200);
}
echo "Total Fees: GHS " . $totalFees . PHP_EOL;

try {
    new MobileMoney(Network::MTN, "05473342");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

