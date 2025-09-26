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

## Features

### Transaction Listing with Advanced Filtering

The SDK provides comprehensive transaction listing functionality with granular filtering capabilities:

- **Date Range Filtering**: Filter transactions by start and end date
- **Status Filtering**: Filter by transaction status and payment status
- **Customer Filtering**: Retrieve transactions for specific customers
- **Transaction Type Filtering**: Filter by payment or refund transactions
- **Amount Range Filtering**: Set minimum and maximum amount filters
- **Currency Filtering**: Filter by specific currency
- **Order/Invoice Filtering**: Find transactions by order ID or invoice ID
- **Pagination Support**: Navigate through large result sets with pagination

#### Basic Usage

```php
use Sipay\Requests\RetrieveTransactionListRequest;
use Sipay\Enums\PaymentStatus;
use Sipay\Enums\TransactionType;

// Basic transaction listing
$request = new RetrieveTransactionListRequest($sipayOptions);
$request->setPage(1)->setLimit(50);

$transactionList = $sipay->transactionListResource()->retrieve($request);

echo "Total transactions: " . $transactionList->getTotalCount();
foreach ($transactionList->getTransactions() as $transaction) {
    echo "Transaction ID: " . $transaction->getTransactionId();
    echo "Amount: " . $transaction->getAmount() . " " . $transaction->getCurrency();
}
```

#### Advanced Filtering

```php
// Filter by date range and status
$request = new RetrieveTransactionListRequest($sipayOptions);
$request->setStartDate('2024-01-01')
    ->setEndDate('2024-01-31')
    ->setPaymentStatus(PaymentStatus::SUCCESS)
    ->setTransactionType(TransactionType::PAYMENT)
    ->setCustomerId('customer_123')
    ->setMinAmount(50.0)
    ->setMaxAmount(1000.0)
    ->setCurrency('TRY');

$filteredTransactions = $sipay->transactionListResource()->retrieve($request);
```

#### Available Filters

- `setCustomerId(string)` - Filter by customer ID
- `setStartDate(string)` - Start date (YYYY-MM-DD format)
- `setEndDate(string)` - End date (YYYY-MM-DD format)
- `setStatus(int)` - Transaction status
- `setTransactionType(string)` - Transaction type (payment, refund)
- `setPaymentStatus(int)` - Payment status (success, failure)
- `setPage(int)` - Page number for pagination
- `setLimit(int)` - Number of results per page
- `setOrderId(string)` - Filter by specific order ID
- `setInvoiceId(string)` - Filter by specific invoice ID
- `setMinAmount(float)` - Minimum transaction amount
- `setMaxAmount(float)` - Maximum transaction amount
- `setCurrency(string)` - Currency code (TRY, USD, EUR, etc.)

## Examples
Included in the project are a number of examples that cover almost all use-cases. Refer to the `examples` folder for transaction listing examples and the `samples` folder for other functionality.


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

