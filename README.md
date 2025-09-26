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

## Transaction Export Functionality

The SDK now includes comprehensive transaction export functionality that allows merchants to export transaction data in CSV and JSON formats with configurable columns.

### Usage

```php
$sipay = new Sipay($sipayOptions);

// Create export request with filters
$exportRequest = new \Sipay\Requests\TransactionExportRequest($sipayOptions);
$exportRequest
    ->setFormat('csv') // or 'json'
    ->setColumns(['transaction_date', 'amount', 'currency', 'merchant_order_id', 'gateway_id', 'fees'])
    ->setStartDate(new DateTime('2024-01-01'))
    ->setEndDate(new DateTime('2024-01-31'))
    ->setLimit(1000)
    ->setTransactionStatus('APPROVED')
    ->setCurrency('TRY');

// Export transactions
$exportedData = $sipay->transactionExportResource()->export($exportRequest);

// Save to file or process as needed
file_put_contents('transactions.csv', $exportedData);
```

### Available Export Formats

- **CSV**: Comma-separated values format suitable for Excel and accounting systems
- **JSON**: Structured JSON format for API integration and data processing

### Configurable Columns

The export functionality supports the following configurable columns:

- `transaction_date` - Transaction timestamp
- `amount` - Transaction amount
- `currency` - Currency code (TRY, USD, EUR)
- `merchant_order_id` - Merchant's order identifier
- `gateway_id` - Payment gateway identifier
- `fees` - Transaction fees
- `transaction_id` - Unique transaction identifier
- `transaction_status` - Transaction status (APPROVED, DECLINED, etc.)
- `payment_method` - Payment method used
- `ref_number` - Reference number
- `installment` - Installment information
- `card_type` - Card type (VISA, MASTERCARD, etc.)
- `merchant_commission` - Merchant commission amount
- `user_commission` - User commission amount
- `settlement_date` - Settlement date

### Filtering Options

- **Date Range**: Filter transactions by start and end dates
- **Transaction Status**: Filter by transaction status
- **Currency**: Filter by currency code
- **Payment Method**: Filter by payment method
- **Limit**: Limit the number of exported records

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

