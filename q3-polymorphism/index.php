<?php
declare(strict_types=1);

// Name: Dzikunu Edward
// Student ID: 22493418
// Question 3: Polymorphism - Checkout Payment Methods

require_once 'Payment.php';

echo "===== CHECKOUT PAYMENT TEST =====\n\n";

// Create different payment methods
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB")
];

// Checkout amount
$amount = 200.00;

echo "----- PAYMENT DETAILS -----\n";

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n\n";

    $totalFees += $payment->getFee($amount);
}

echo "----- TOTAL FEES -----\n";

echo "Total fees collected: GHS "
    . number_format($totalFees, 2) . "\n";

// Test invalid mobile money phone number
echo "\n----- INVALID MOBILE MONEY TEST -----\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "241234567"
    );

    echo "Invalid phone number was accepted.\n";
} catch (InvalidArgumentException $error) {
    echo "Rejected: " . $error->getMessage() . "\n";
}

echo "\n===== TESTING COMPLETED =====\n";
