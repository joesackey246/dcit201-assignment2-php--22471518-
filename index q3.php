<?php
// Name: Joseph Sackey | Student ID: 22471518 | Question 3
declare(strict_types=1);

require 'payments.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200) . PHP_EOL;
    $totalFees += $method->getFee(200);
}
printf('Total fees: GHS %.2f' . PHP_EOL, $totalFees);

try { new MobileMoney(Network::Telecel, '12345'); }
catch (InvalidArgumentException $e) { echo 'Caught: ' . $e->getMessage() . PHP_EOL; }
