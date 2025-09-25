<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Sipay\Sipay;
use Sipay\SipayOptions;
use Sipay\Requests\ListTransactionsRequest;
use Sipay\Enums\TransactionStatus;
use Sipay\Enums\TransactionType;
use Sipay\Enums\ExportFormat;

// Initialize Sipay SDK
$options = new SipayOptions(
    'your_api_key',
    'your_api_secret',
    'your_merchant_key',
    'your_merchant_id',
    'https://provisioning.sipay.com.tr/ccpayment'
);

$sipay = new Sipay($options);

// Example 1: List all transactions for a date range
echo "=== Example 1: List transactions by date range ===\n";

$transactionList = $sipay->transactionListResource();

$request = $sipay->createRequest(ListTransactionsRequest::class);
$request->setStartDate('2024-01-01')
    ->setEndDate('2024-01-31')
    ->setLimit(50)
    ->setOffset(0);

try {
    $result = $transactionList->list($request);
    echo "Found {$result->getTotalCount()} transactions\n";

    foreach ($result->getTransactions() as $transaction) {
        echo "Transaction ID: {$transaction->getTransactionId()}, Amount: {$transaction->getAmount()}, Status: {$transaction->getStatus()}\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Example 2: Filter transactions by status and type
echo "\n=== Example 2: Filter transactions ===\n";

$request2 = $sipay->createRequest(ListTransactionsRequest::class);
$request2->setStartDate('2024-01-01')
    ->setEndDate('2024-12-31')
    ->setStatus(TransactionStatus::SUCCESSFUL)
    ->setTransactionType(TransactionType::AUTH)
    ->setCustomerId('customer_123');

try {
    $result2 = $transactionList->list($request2);

    // Further filter by status using local filtering methods
    $successfulTransactions = $result2->filterByStatus(TransactionStatus::SUCCESSFUL);
    $authTransactions = $result2->filterByType(TransactionType::AUTH);
    $customerTransactions = $result2->filterByCustomerId('customer_123');

    echo "Successful transactions: " . count($successfulTransactions) . "\n";
    echo "Auth transactions: " . count($authTransactions) . "\n";
    echo "Customer transactions: " . count($customerTransactions) . "\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Example 3: Export transactions to CSV
echo "\n=== Example 3: Export transactions to CSV ===\n";

$request3 = $sipay->createRequest(ListTransactionsRequest::class);
$request3->setStartDate('2024-01-01')
    ->setEndDate('2024-01-31')
    ->setStatus(TransactionStatus::SUCCESSFUL);

try {
    $result3 = $transactionList->list($request3);

    // Export all columns to CSV
    $csvData = $result3->exportToCSV();
    file_put_contents('transactions_full.csv', $csvData);
    echo "Full CSV export saved to transactions_full.csv\n";

    // Export specific columns to CSV
    $customColumns = [
        'transaction_date',
        'transaction_id',
        'merchant_order_id',
        'gateway_id',
        'amount',
        'currency',
        'status',
        'total_fees'
    ];
    $customCsvData = $result3->exportToCSV($customColumns);
    file_put_contents('transactions_custom.csv', $customCsvData);
    echo "Custom CSV export saved to transactions_custom.csv\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Example 4: Export transactions to JSON
echo "\n=== Example 4: Export transactions to JSON ===\n";

try {
    $result4 = $transactionList->list($request3);

    // Export all fields to JSON
    $jsonData = $result4->exportToJSON();
    file_put_contents('transactions.json', $jsonData);
    echo "JSON export saved to transactions.json\n";

    // Export specific fields to JSON
    $jsonCustomData = $result4->exportToJSON(['transaction_id', 'amount', 'status', 'transaction_date']);
    file_put_contents('transactions_custom.json', $jsonCustomData);
    echo "Custom JSON export saved to transactions_custom.json\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Example 5: Using the generic export method
echo "\n=== Example 5: Generic export method ===\n";

try {
    $result5 = $transactionList->list($request3);

    // Export to CSV using generic method
    $csvExport = $result5->export(ExportFormat::CSV, ['transaction_id', 'amount', 'currency']);
    echo "CSV Export (first 200 chars): " . substr($csvExport, 0, 200) . "...\n";

    // Export to JSON using generic method
    $jsonExport = $result5->export(ExportFormat::JSON, ['transaction_id', 'amount', 'status']);
    echo "JSON Export (first 200 chars): " . substr($jsonExport, 0, 200) . "...\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Example 6: Get paginated results with metadata
echo "\n=== Example 6: Paginated results ===\n";

$request6 = $sipay->createRequest(ListTransactionsRequest::class);
$request6->setStartDate('2024-01-01')
    ->setEndDate('2024-12-31')
    ->setLimit(10)
    ->setOffset(0);

try {
    $paginatedResult = $transactionList->getPaginated($request6);

    echo "Total transactions: {$paginatedResult['total_count']}\n";
    echo "Has next page: " . ($paginatedResult['has_next_page'] ? 'Yes' : 'No') . "\n";
    echo "Has previous page: " . ($paginatedResult['has_previous_page'] ? 'Yes' : 'No') . "\n";
    echo "Next page token: {$paginatedResult['next_page_token']}\n";
    echo "Previous page token: {$paginatedResult['previous_page_token']}\n";
    echo "Current page transactions: " . count($paginatedResult['transactions']) . "\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Example 7: Get transaction summary statistics
echo "\n=== Example 7: Transaction summary ===\n";

try {
    $result7 = $transactionList->list($request3);
    $summary = $result7->getSummary();

    echo "Summary Statistics:\n";
    echo "- Total transactions: {$summary['total_transactions']}\n";
    echo "- Total amount: {$summary['total_amount']}\n";
    echo "- Total fees: {$summary['total_fees']}\n";

    echo "- Status breakdown:\n";
    foreach ($summary['status_breakdown'] as $status => $count) {
        echo "  * {$status}: {$count}\n";
    }

    echo "- Type breakdown:\n";
    foreach ($summary['type_breakdown'] as $type => $count) {
        echo "  * {$type}: {$count}\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n=== Examples completed ===\n";