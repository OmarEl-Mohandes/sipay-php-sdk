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

## Examples
Included in the project are a number of examples that cover almost all use-cases. Refer to the `samples` folder for more info.

### Payment Links

Payment links provide a simple way to accept payments without building a full checkout flow. You can create payment links with various parameters and retrieve their details later.

#### Creating a Payment Link

```php
// Create a payment link with minimal parameters
$paymentLink = $sipay->paymentLinkResource()->create([
    'amount' => 1000, // Amount in kuruş (cents)
    'currency' => 'TRY',
    'description' => 'Order #12345 - T-Shirt',
    'customer' => [
        'name' => 'John',
        'surname' => 'Doe'
    ]
]);

echo "Payment URL: " . $paymentLink->getLink();
echo "Order ID: " . $paymentLink->getOrderId();
```

#### Creating a Payment Link with Advanced Parameters

```php
$paymentLink = $sipay->paymentLinkResource()->create([
    'amount' => 5000,
    'currency' => 'TRY',
    'description' => 'Premium Package Purchase',
    'installments' => 3, // Allow up to 3 installments
    'invoice_id' => 'INV-2024-001', // Optional: specify invoice ID
    'customer' => [
        'name' => 'Jane',
        'surname' => 'Smith'
    ],
    'redirect_urls' => [
        'return_url' => 'https://yoursite.com/payment/success',
        'cancel_url' => 'https://yoursite.com/payment/cancel'
    ],
    'billing' => [
        'address1' => '123 Main Street',
        'city' => 'Istanbul',
        'postcode' => '34000',
        'country' => 'TURKEY',
        'email' => 'jane@example.com',
        'phone' => '905551234567'
    ],
    'items' => [
        [
            'name' => 'Premium Package',
            'price' => 4000,
            'quantity' => 1,
            'description' => '1 year premium subscription'
        ],
        [
            'name' => 'Setup Fee',
            'price' => 1000,
            'quantity' => 1,
            'description' => 'One-time setup fee'
        ]
    ],
    'metadata' => [
        'order_type' => 0,
        'transaction_type' => 1,
        'discount' => 500,
        'coupon' => 'SAVE10'
    ]
]);

echo "Payment URL: " . $paymentLink->getLink();
```

#### Retrieving Payment Link Details

```php
// Retrieve payment link details by link ID
$linkId = 'your-payment-link-id';
$paymentLink = $sipay->paymentLinkResource()->get($linkId);

echo "Link Status: " . $paymentLink->getSuccessMessage();
echo "Payment URL: " . $paymentLink->getLink();
echo "Order ID: " . $paymentLink->getOrderId();
```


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

