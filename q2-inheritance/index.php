<?php
declare(strict_types=1);
// Name: Steve Donkor Hark, Student ID: 22453766, Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice  = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk  = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-01-31');
$tv    = new ElectronicItem('LED TV 43 inch', 3200.00, 'EL-001', 24);
$phone = new SmartPhone('Galaxy A15', 2500.00, 'PH-001', 12, 128);

foreach ([$rice, $milk, $tv, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = date('Y-m-d');
echo "Rice expired: " . var_export($rice->isExpired($today), true) . PHP_EOL;
echo "Milk expired: " . var_export($milk->isExpired($today), true) . PHP_EOL;

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . PHP_EOL;

echo "Phone is a Product: " . var_export($phone instanceof Product, true) . PHP_EOL;

echo "Parent of SmartPhone: " . get_parent_class($phone) . PHP_EOL;
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . PHP_EOL;