<?php
// Camila Awurakua Nelson
// 222433028
// Question 2: Inheritance

declare(strict_types=1);

require_once  __DIR__ . '/FoodItem.php';
require_once  __DIR__ . '/SmartPhone.php';

$sugar = new FoodItem("Suagr 2kg", 35, "FD-009", "2028-03-12");
$cornflakes = new FoodItem("Kellogs Cornflakes", 80, "FD-007", "2025-09-15");
$iron = new ElectronicItem("Phillips Dry Iron HD117", 300, "FD-005", 12);
$phone = new SmartPhone("iPhone 16",13000, "FD-004",12,256);

echo $sugar->getSummary() . PHP_EOL;
echo $cornflakes->getSummary() . PHP_EOL;
echo $iron->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

$today = "2026-12-25";
echo "Sugar expired? " . ($sugar->isExpired($today) ? "Yes" : "No") . PHP_EOL;
echo "Cornflakes expired? " . ($cornflakes->isExpired($today) ? "Yes" : "No") . PHP_EOL;

$phone->applyDiscount(30);
echo "30% Discount for phone: " . $phone->getSummary() . PHP_EOL;

echo "Is smartphone a product? " . ($phone instanceof  Product ? "Yes" : "No") . PHP_EOL;
echo "Parent of Smart Phone: " . get_parent_class($phone) . PHP_EOL;
echo "Parent of Electronic Item: " . get_parent_class($iron) . PHP_EOL;
