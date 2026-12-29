<?php
// Name: King Tei Jedidiah Otum | Student ID: 22468382 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 18.50, "FD-002", "2026-11-15");
$kettle = new ElectronicItem("Electric Kettle", 150.00, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 2000.00, "PH-001", 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = "2026-12-29";
foreach (["Rice" => $rice, "Milk" => $milk] as $label => $food) {
    echo "$label expired: " . ($food->isExpired($today) ? "Yes" : "No") . "\n";
}

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . "\n";

echo "SmartPhone is a Product: " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";