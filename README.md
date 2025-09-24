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

## Handling Sipay Webhooks Securely

Sipay sends webhook notifications to inform your application about payment events (success, failure, refunds, etc.). To ensure security, you must validate webhook signatures before processing events.

### Setting up Webhook Validation

#### Option 1: Using Webhook Secret (Recommended)

```php
use Sipay\WebhookValidator;

// Create validator with dedicated webhook secret
$validator = new WebhookValidator('your-webhook-secret-key');
```

#### Option 2: Using API Secret

```php
use Sipay\WebhookValidator;
use Sipay\SipayOptions;

// Create validator from existing Sipay options
$sipayOptions = new SipayOptions(
    '<API KEY>', '<API SECRET>', '<MERCHANT KEY>', '<MERCHANT ID>'
);
$validator = WebhookValidator::fromSipayOptions($sipayOptions);
```

### Validating Webhook Requests

```php
// Get headers and raw body from the webhook request
$headers = getallheaders(); // or manually parse $_SERVER headers
$body = file_get_contents('php://input');

// Validate signature
if (!$validator->validateSignature($headers, $body)) {
    http_response_code(401);
    die('Invalid signature');
}

// Check for replay attacks (optional but recommended)
if ($validator->isReplay($headers)) {
    http_response_code(401);
    die('Request too old or invalid timestamp');
}

// Parse the event
try {
    $event = $validator->parseEvent($body);

    // Process the event
    switch ($event['type']) {
        case 'payment.completed':
            // Handle successful payment
            handlePaymentSuccess($event['id'], $event['payload']);
            break;

        case 'payment.failed':
            // Handle failed payment
            handlePaymentFailure($event['id'], $event['payload']);
            break;

        case 'refund.completed':
            // Handle refund
            handleRefund($event['id'], $event['payload']);
            break;
    }

    http_response_code(200);
    echo 'OK';

} catch (InvalidArgumentException $e) {
    http_response_code(400);
    die('Invalid event format');
}
```

### Complete Example

See `samples/webhook_listener.php` for a complete, production-ready webhook handler example with:

- Proper signature validation
- Replay attack protection
- Event parsing and processing
- Security logging
- Error handling

### Webhook Configuration

1. **Configure Webhook URL**: Set your webhook endpoint URL in the Sipay dashboard
2. **Use HTTPS**: Always use HTTPS for webhook endpoints in production
3. **Store Secret Safely**: Store your webhook secret in environment variables or secure configuration
4. **Log Events**: Log all webhook attempts for debugging and security monitoring

### Security Best Practices

- ✅ **Always validate signatures** before processing webhook events
- ✅ **Use HTTPS endpoints** for webhook URLs
- ✅ **Implement replay protection** to prevent old requests from being processed
- ✅ **Log webhook attempts** for security monitoring
- ✅ **Return appropriate HTTP status codes** (200 for success, 400/401 for errors)
- ✅ **Handle errors gracefully** without exposing internal system details
- ✅ **Store webhook secrets securely** (environment variables, not in code)

### Troubleshooting

- **Invalid Signature**: Check that your webhook secret matches what's configured in Sipay
- **Request Too Old**: Verify system clocks are synchronized; adjust timestamp tolerance if needed
- **JSON Parse Error**: Ensure you're reading the raw request body, not processed POST data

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

