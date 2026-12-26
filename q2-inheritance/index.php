<?php
declare(strict_types=1);

/*
Name: Christabel Naa Dedei Tagoe
Student ID: 22469764
Question: 2 - Inheritance
*/

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "CAMPUS SHOP PRODUCTS\n";
echo "--------------------\n\n";

// Create two food items
$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-01-10");
$food2 = new FoodItem("Milk Powder", 85.00, "FD-002", "2027-12-30");

// Create an electronic item
$electronic = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);

// Create a smartphone
$phone = new SmartPhone("Samsung Galaxy", 3200.00, "SP-001", 12, 256);

// Display product summaries
echo "PRODUCT SUMMARIES\n";
echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

// Check expiry dates
echo "FOOD EXPIRY CHECK\n";
echo "Jasmine Rice expired: ";
var_dump($food1->isExpired("2026-12-26"));

echo "Milk Powder expired: ";
var_dump($food2->isExpired("2026-12-26"));

// Apply discount to smartphone
echo "\nSMARTPHONE DISCOUNT\n";
$phone->applyDiscount(10);
echo "After 10% discount:\n";
echo $phone->getSummary() . "\n";

// Check inheritance
echo "\nINHERITANCE CHECK\n";

echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "SmartPhone parent class: ";
echo get_parent_class($phone) . "\n";

echo "ElectronicItem parent class: ";
echo get_parent_class(ElectronicItem::class) . "\n";