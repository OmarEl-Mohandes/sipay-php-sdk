<?php

declare(strict_types=1);

use DateTime;
use Sipay\Requests\TransactionExportRequest;

require_once __DIR__ . '/test_config.php';

// Example 1: Basic CSV export with all columns
echo "=== Example 1: Basic CSV Export ===" . PHP_EOL;
$csvRequest = new TransactionExportRequest($sipayOptions);
$csvRequest->setFormat('csv');

$csvData = $sipay->transactionExportResource()->export($csvRequest);
echo "CSV Export (first 200 characters):" . PHP_EOL;
echo substr($csvData, 0, 200) . "..." . PHP_EOL . PHP_EOL;

// Example 2: JSON export with specific columns
echo "=== Example 2: JSON Export with Specific Columns ===" . PHP_EOL;
$jsonRequest = new TransactionExportRequest($sipayOptions);
$jsonRequest
    ->setFormat('json')
    ->setColumns(['transaction_date', 'amount', 'currency', 'merchant_order_id', 'transaction_status']);

$jsonData = $sipay->transactionExportResource()->export($jsonRequest);
echo "JSON Export:" . PHP_EOL;
echo $jsonData . PHP_EOL . PHP_EOL;

// Example 3: Filtered export with date range and status
echo "=== Example 3: Filtered Export ===" . PHP_EOL;
$filteredRequest = new TransactionExportRequest($sipayOptions);
$filteredRequest
    ->setFormat('json')
    ->setStartDate(new DateTime('2024-01-15'))
    ->setEndDate(new DateTime('2024-01-17'))
    ->setTransactionStatus('APPROVED')
    ->setLimit(10)
    ->setColumns(['transaction_date', 'amount', 'currency', 'transaction_status']);

$filteredData = $sipay->transactionExportResource()->export($filteredRequest);
echo "Filtered Export:" . PHP_EOL;
echo $filteredData . PHP_EOL . PHP_EOL;

// Example 4: Currency-specific export
echo "=== Example 4: Currency-specific Export ===" . PHP_EOL;
$currencyRequest = new TransactionExportRequest($sipayOptions);
$currencyRequest
    ->setFormat('csv')
    ->setCurrency('TRY')
    ->setColumns(['transaction_date', 'amount', 'currency', 'fees', 'merchant_commission']);

$currencyData = $sipay->transactionExportResource()->export($currencyRequest);
echo "Currency-filtered CSV Export:" . PHP_EOL;
echo $currencyData . PHP_EOL . PHP_EOL;

// Example 5: Export for accounting integration
echo "=== Example 5: Accounting Integration Export ===" . PHP_EOL;
$accountingRequest = new TransactionExportRequest($sipayOptions);
$accountingRequest
    ->setFormat('csv')
    ->setColumns([
        'transaction_date',
        'merchant_order_id',
        'amount',
        'currency',
        'fees',
        'merchant_commission',
        'transaction_status',
        'settlement_date'
    ])
    ->setTransactionStatus('APPROVED')
    ->setStartDate(new DateTime('2024-01-01'))
    ->setEndDate(new DateTime('2024-01-31'));

$accountingData = $sipay->transactionExportResource()->export($accountingRequest);

// Save to file for accounting system
$filename = 'transactions_' . date('Y-m-d_H-i-s') . '.csv';
file_put_contents($filename, $accountingData);
echo "Accounting data exported to: {$filename}" . PHP_EOL;
echo "First 300 characters of exported data:" . PHP_EOL;
echo substr($accountingData, 0, 300) . "..." . PHP_EOL;