<?php
// Name: King Tei Jedidiah Otum | Student ID: 22468382 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/payments.php';

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("GCB"),
];

$totalFees = 0;
foreach ($methods as $method) {
    echo checkout($method, 200) . "\n";
    $totalFees += $method->getFee(200);
}
printf("Total fees: GHS %.2f\n", $totalFees);

try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}
