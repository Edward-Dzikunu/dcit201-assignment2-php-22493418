<?php
declare(strict_types=1);

// Name: Dzikunu Edward
// Student ID: 22493418
// Question 2: Inheritance - Campus Shop Products

require_once 'Product.php';

echo "===== CAMPUS SHOP PRODUCT TEST =====\n\n";

// Create two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-01-15"
);

$food2 = new FoodItem(
    "Cooking Oil 2L",
    85.00,
    "FD-002",
    "2027-12-31"
);

// Create an electronic item
$electronic = new ElectronicItem(
    "HP Wireless Mouse",
    150.00,
    "EL-001",
    12
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy A56",
    3500.00,
    "SP-001",
    24,
    256
);

// Display product summaries
echo "----- PRODUCT SUMMARIES -----\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Test expiry dates
echo "\n----- FOOD EXPIRY TEST -----\n";

$today = "2026-12-26";

echo "Jasmine Rice expired: ";
echo $food1->isExpired($today) ? "Yes\n" : "No\n";

echo "Cooking Oil expired: ";
echo $food2->isExpired($today) ? "Yes\n" : "No\n";

// Test inherited discount method
echo "\n----- DISCOUNT TEST -----\n";

echo "Phone price before discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Phone price after 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

// Test inheritance relationships
echo "\n----- INHERITANCE TEST -----\n";

echo "SmartPhone is an ElectronicItem: ";
var_dump($phone instanceof ElectronicItem);

echo "SmartPhone is a Product: ";
var_dump($phone instanceof Product);

echo "SmartPhone parent class: "
    . get_parent_class($phone) . "\n";

echo "ElectronicItem parent class: "
    . get_parent_class($electronic) . "\n";

// Test final method protection
echo "\n----- FINAL METHOD TEST -----\n";

echo "Product SKU: " . $phone->getSku() . "\n";

echo "\n===== TESTING COMPLETED =====\n";
