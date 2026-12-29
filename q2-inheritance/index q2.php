<?php
// Name: Joseph Sackey | Student ID: 22471518 | Question 2
declare(strict_types=1);

require 'products.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-15');
$tv = new ElectronicItem('LED TV 43in', 3200, 'EL-001', 24);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 12, 128);

foreach ([$rice, $milk, $tv, $phone] as $p) {
    echo $p->getSummary() . PHP_EOL;
}

$today = '2026-12-28'; // fixed so the output is repeatable
foreach ([$rice, $milk] as $f) {
    echo $f->getSku() . ($f->isExpired($today) ? ' is expired' : ' is not expired') . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% off: ' . $phone->getSummary() . PHP_EOL;

try { $phone->applyDiscount(150); }
catch (InvalidArgumentException $e) { echo 'Caught: ' . $e->getMessage() . PHP_EOL; }

var_dump($phone instanceof Product);
echo get_parent_class($phone) . PHP_EOL;
echo get_parent_class(get_parent_class($phone)) . PHP_EOL;
