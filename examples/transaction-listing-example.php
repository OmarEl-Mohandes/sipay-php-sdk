<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Sipay\Enums\PaymentStatus;
use Sipay\Enums\TransactionType;
use Sipay\Requests\RetrieveTransactionListRequest;
use Sipay\Sipay;
use Sipay\SipayOptions;

// Initialize Sipay with your credentials
$options = new SipayOptions(
    'your_api_key',
    'your_api_secret',
    'your_merchant_key',
    'your_merchant_id'
);

$sipay = new Sipay($options);

// Example 1: Basic transaction listing
echo "=== Example 1: Basic Transaction Listing ===\n";

$request = new RetrieveTransactionListRequest($options);
$request->setPage(1)
    ->setLimit(50);

$transactionList = $sipay->transactionListResource()->retrieve($request);

echo "Total transactions: " . $transactionList->getTotalCount() . "\n";
echo "Current page: " . $transactionList->getCurrentPage() . "\n";
echo "Total pages: " . $transactionList->getTotalPages() . "\n";

foreach ($transactionList->getTransactions() as $transaction) {
    echo "Transaction ID: " . $transaction->getTransactionId() . "\n";
    echo "Order ID: " . $transaction->getOrderId() . "\n";
    echo "Amount: " . $transaction->getAmount() . " " . $transaction->getCurrency() . "\n";
    echo "Status: " . $transaction->getStatus() . "\n";
    echo "---\n";
}

// Example 2: Advanced filtering - Date range and status
echo "\n=== Example 2: Date Range and Status Filtering ===\n";

$filteredRequest = new RetrieveTransactionListRequest($options);
$filteredRequest->setStartDate('2024-01-01')
    ->setEndDate('2024-01-31')
    ->setPaymentStatus(PaymentStatus::SUCCESS)
    ->setPage(1)
    ->setLimit(25);

$filteredTransactions = $sipay->transactionListResource()->retrieve($filteredRequest);

echo "Successful transactions in January 2024: " . $filteredTransactions->getTotalCount() . "\n";

// Example 3: Filter by customer and transaction type
echo "\n=== Example 3: Customer and Transaction Type Filtering ===\n";

$customerRequest = new RetrieveTransactionListRequest($options);
$customerRequest->setCustomerId('customer_123')
    ->setTransactionType(TransactionType::PAYMENT)
    ->setMinAmount(50.0)
    ->setMaxAmount(1000.0)
    ->setCurrency('TRY');

$customerTransactions = $sipay->transactionListResource()->retrieve($customerRequest);

echo "Customer transactions: " . $customerTransactions->getTotalCount() . "\n";

// Example 4: Pagination through results
echo "\n=== Example 4: Pagination Example ===\n";

$currentPage = 1;
do {
    $paginationRequest = new RetrieveTransactionListRequest($options);
    $paginationRequest->setPage($currentPage)
        ->setLimit(10);

    $pageResults = $sipay->transactionListResource()->retrieve($paginationRequest);

    echo "Page {$currentPage}: " . count($pageResults->getTransactions()) . " transactions\n";

    foreach ($pageResults->getTransactions() as $transaction) {
        echo "  - " . $transaction->getTransactionId() .
             " (" . $transaction->getAmount() . " " . $transaction->getCurrency() . ")\n";
    }

    $currentPage++;
} while ($pageResults->getHasNextPage() && $currentPage <= 3); // Limit to 3 pages for demo

// Example 5: Filter by specific order or invoice
echo "\n=== Example 5: Specific Order/Invoice Filtering ===\n";

$specificRequest = new RetrieveTransactionListRequest($options);
$specificRequest->setOrderId('specific_order_123');
// OR
// $specificRequest->setInvoiceId('specific_invoice_456');

$specificTransactions = $sipay->transactionListResource()->retrieve($specificRequest);

if ($specificTransactions->getTotalCount() > 0) {
    $transaction = $specificTransactions->getTransactions()[0];
    echo "Found transaction:\n";
    echo "  Transaction ID: " . $transaction->getTransactionId() . "\n";
    echo "  Order ID: " . $transaction->getOrderId() . "\n";
    echo "  Amount: " . $transaction->getAmount() . " " . $transaction->getCurrency() . "\n";
    echo "  Transaction Date: " . $transaction->getTransactionDate() . "\n";
    echo "  Settlement Date: " . $transaction->getSettlementDate() . "\n";
    echo "  Card Type: " . $transaction->getCardType() . "\n";
    echo "  Card Number: " . $transaction->getCardNumber() . "\n";
    echo "  Merchant Commission: " . $transaction->getMerchantCommission() . "\n";
    echo "  Refunded Amount: " . $transaction->getTotalRefundedAmount() . "\n";
} else {
    echo "No transactions found for this order.\n";
}

echo "\n=== Transaction Listing Examples Complete ===\n";