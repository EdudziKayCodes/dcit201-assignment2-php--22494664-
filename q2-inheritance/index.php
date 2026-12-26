<?php
// Name: KUAGBEDZI EDUDZI KOFI | Student ID: 22494664 | Question 2
declare(strict_types=1);

require __DIR__ . '/Products.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-08-31');
$milk = new FoodItem('Fresh Milk 1L', 25.50, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000.00, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = '2026-12-26';
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ' expired: ' . ($food->isExpired($today) ? 'yes' : 'no') . "\n";
}

$phone->applyDiscount(10);
echo "After 10% off: {$phone->getSummary()}\n";
echo 'New price: ' . number_format($phone->getPrice(), 2) . "\n";

echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . "\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Rejected: {$e->getMessage()}\n";
}
