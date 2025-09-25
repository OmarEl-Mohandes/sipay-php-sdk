# Sipay Payments PHP-SDK

Sipay, is a payment gateway that provides a secure and easy-to-use payment infrastructure. 

This package is a PHP SDK for the Sipay API.

> **Important:**
> This package is still in development. Please use it with caution and report any issues you encounter.

# Requirements

- PHP 7.4+
- ext-curl, ext-json, ext-openssl extensions

## Installation
Run the following command under your project to install the package via [Composer](https://getcomposer.org/download/)
```bash
composer require sipay-tr/sipay-php-sdk
```

## Getting Started

You can create a new instance of the Sipay class by passing the required parameters to the constructor. You can find the required parameters in the sample code below.

```php
$sipayOptions = new \Sipay\SipayOptions(
    '<API KEY>',
    '<API SECRET>',
    '<MERCHANT KEY>',
    '<MERCHANT ID>',
    'https://app.sipay.com.tr/ccpayment'
);
$sipay = new Sipay($sipayOptions);
```

> **Note:** 
> For Test API server and credentials, you can check the [Sipay API Documentation](https://apidocs.sipay.com.tr/#tag/Erisim-URL'leri)

## Transaction Management & Export Features

The SDK now includes comprehensive transaction management features for merchants to efficiently reconcile payments, refunds, and fees with their internal accounting systems.

### Transaction Listing

List transactions with various filtering options:

```php
use Sipay\Requests\ListTransactionsRequest;
use Sipay\Enums\TransactionStatus;
use Sipay\Enums\TransactionType;

$transactionList = $sipay->transactionListResource();

$request = $sipay->createRequest(ListTransactionsRequest::class);
$request->setStartDate('2024-01-01')
    ->setEndDate('2024-01-31')
    ->setStatus(TransactionStatus::SUCCESSFUL)
    ->setTransactionType(TransactionType::AUTH)
    ->setCustomerId('customer_123')
    ->setLimit(50);

$result = $transactionList->list($request);
```

### Filtering Capabilities

Filter transactions by various criteria:

```php
// Filter by status
$successfulTransactions = $result->filterByStatus(TransactionStatus::SUCCESSFUL);

// Filter by transaction type
$authTransactions = $result->filterByType(TransactionType::AUTH);

// Filter by date range
$dateRangeTransactions = $result->filterByDateRange('2024-01-01', '2024-01-31');

// Filter by customer ID
$customerTransactions = $result->filterByCustomerId('customer_123');
```

### Export Functionality

Export transaction data in CSV or JSON formats:

```php
use Sipay\Enums\ExportFormat;

// Export to CSV with default columns
$csvData = $result->exportToCSV();
file_put_contents('transactions.csv', $csvData);

// Export to CSV with custom columns
$customColumns = [
    'transaction_date',
    'transaction_id',
    'merchant_order_id',
    'gateway_id',
    'amount',
    'currency',
    'total_fees'
];
$customCsvData = $result->exportToCSV($customColumns);

// Export to JSON
$jsonData = $result->exportToJSON();
$customJsonData = $result->exportToJSON($customColumns);

// Generic export method
$csvExport = $result->export(ExportFormat::CSV, $customColumns);
$jsonExport = $result->export(ExportFormat::JSON, $customColumns);
```

### Pagination Support

Handle large transaction datasets with pagination:

```php
$request = $sipay->createRequest(ListTransactionsRequest::class);
$request->setLimit(10)->setOffset(0);

$paginatedResult = $transactionList->getPaginated($request);

echo "Total: {$paginatedResult['total_count']}\n";
echo "Has next page: " . ($paginatedResult['has_next_page'] ? 'Yes' : 'No') . "\n";
echo "Transactions: " . count($paginatedResult['transactions']) . "\n";
```

### Summary Statistics

Get comprehensive statistics about your transactions:

```php
$summary = $result->getSummary();

echo "Total transactions: {$summary['total_transactions']}\n";
echo "Total amount: {$summary['total_amount']}\n";
echo "Total fees: {$summary['total_fees']}\n";

// Status and type breakdowns
foreach ($summary['status_breakdown'] as $status => $count) {
    echo "{$status}: {$count}\n";
}
```

### Available Transaction Filters

- **Date Range**: `startDate`, `endDate`
- **Status**: `successful`, `failed`, `pending`, `cancelled`, `refunded`, `partially_refunded`
- **Transaction Type**: `Auth`, `PreAuth`
- **Customer ID**: Filter by specific customer
- **Merchant Order ID**: Filter by merchant's order identifier
- **Pagination**: `limit`, `offset` for result pagination

### Export Column Options

The following columns are available for export:

- `transaction_id` - Unique transaction identifier
- `order_id` - Internal order ID
- `merchant_order_id` - Merchant's order identifier
- `gateway_id` - Payment gateway identifier
- `customer_id` - Customer identifier
- `transaction_date` - Transaction timestamp
- `amount` - Transaction amount
- `currency` - Transaction currency
- `status` - Transaction status
- `transaction_type` - Type of transaction
- `payment_method` - Payment method used
- `total_fees` - Total fees charged
- `merchant_commission` - Commission charged to merchant
- `user_commission` - Commission charged to user
- `settlement_date` - Settlement date
- `installment` - Number of installments
- `card_type` - Credit card type
- `ref_number` - Reference number
- `refunded_amount` - Amount refunded

## Examples
Included in the project are a number of examples that cover almost all use-cases. Refer to the `samples` folder for more info.


## Testing

You can run the tests as following command below:
```bash
./vendor/bin/phpunit
```

To run a test file, you can use the following example command:

```bash
.vendor/bin/phpunit tests/Sipay/Resources/TokenTest.php 
```

To run a test method in test file, you can use the following example command:

```bash
./vendor/bin/phpunit --filter testRetrieveWithSuccessfulResponse tests/Sipay/Resources/CardListTest.php
```

