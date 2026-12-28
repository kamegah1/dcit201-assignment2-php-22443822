<?php
declare(strict_types=1);

// Name: Klenam Amegah
// Student ID: 22443822
// Question: Q2 - Inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$today = '2026-12-28';

$expiredFood = new FoodItem('Whole Milk 1L', 25.00, 'FD-001', '2026-12-01');
$freshFood   = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-002', '2027-06-15');
$laptop      = new ElectronicItem('HP EliteBook 1040 G8', 9500.00, 'EL-101', 12);
$phone       = new SmartPhone('Galaxy A32 5G', 3200.00, 'SP-201', 12, 128);

echo "=== Q2: Campus Shop Products ===\n\n";

echo $expiredFood->getSummary() . "\n";
echo $freshFood->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "Is {$expiredFood->getSku()} expired as of {$today}? " . ($expiredFood->isExpired($today) ? 'Yes' : 'No') . "\n";
echo "Is {$freshFood->getSku()} expired as of {$today}? " . ($freshFood->isExpired($today) ? 'Yes' : 'No') . "\n\n";

echo "Applying 10% discount to smartphone...\n";
$phone->applyDiscount(10.0);
echo "Updated summary: " . $phone->getSummary() . "\n\n";

echo "Is SmartPhone an instance of Product? " . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo "Parent class of SmartPhone: " . get_parent_class($phone) . "\n";
