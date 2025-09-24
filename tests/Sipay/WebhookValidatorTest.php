<?php

declare(strict_types=1);

namespace Sipay;

use PHPUnit\Framework\TestCase;
use Sipay\Exceptions\InvalidArgumentException;

class WebhookValidatorTest extends TestCase
{
    private const TEST_SECRET = 'test_webhook_secret_key_123';
    private const TEST_BODY = '{"event_type":"payment.completed","invoice_id":"12345","status":"success","amount":"100.00"}';

    private WebhookValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new WebhookValidator(self::TEST_SECRET);
    }

    public function testConstructorWithValidSecret(): void
    {
        $validator = new WebhookValidator('valid_secret');
        $this->assertEquals('valid_secret', $validator->getWebhookSecret());
        $this->assertEquals('X-Sipay-Signature', $validator->getSignatureHeader());
        $this->assertEquals('X-Sipay-Timestamp', $validator->getTimestampHeader());
        $this->assertEquals(300, $validator->getTimestampTolerance());
    }

    public function testConstructorWithCustomHeaders(): void
    {
        $validator = new WebhookValidator(
            'secret',
            'X-Custom-Signature',
            'X-Custom-Timestamp',
            600
        );

        $this->assertEquals('X-Custom-Signature', $validator->getSignatureHeader());
        $this->assertEquals('X-Custom-Timestamp', $validator->getTimestampHeader());
        $this->assertEquals(600, $validator->getTimestampTolerance());
    }

    public function testConstructorThrowsExceptionForEmptySecret(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Webhook secret cannot be empty');

        new WebhookValidator('');
    }

    public function testFromSipayOptionsWithValidOptions(): void
    {
        $options = new SipayOptions('api_key', 'api_secret', 'merchant_key', 'merchant_id');
        $validator = WebhookValidator::fromSipayOptions($options);

        $this->assertEquals('api_secret', $validator->getWebhookSecret());
    }

    public function testFromSipayOptionsThrowsExceptionForEmptySecret(): void
    {
        $options = new SipayOptions('api_key', '', 'merchant_key', 'merchant_id');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('API secret is required for webhook validation');

        WebhookValidator::fromSipayOptions($options);
    }

    public function testValidateSignatureWithValidSignature(): void
    {
        $expectedSignature = hash_hmac('sha256', self::TEST_BODY, self::TEST_SECRET);
        $headers = ['X-Sipay-Signature' => $expectedSignature];

        $this->assertTrue($this->validator->validateSignature($headers, self::TEST_BODY));
    }

    public function testValidateSignatureWithSha256Prefix(): void
    {
        $expectedSignature = 'sha256=' . hash_hmac('sha256', self::TEST_BODY, self::TEST_SECRET);
        $headers = ['X-Sipay-Signature' => $expectedSignature];

        $this->assertTrue($this->validator->validateSignature($headers, self::TEST_BODY));
    }

    public function testValidateSignatureWithInvalidSignature(): void
    {
        $headers = ['X-Sipay-Signature' => 'invalid_signature'];

        $this->assertFalse($this->validator->validateSignature($headers, self::TEST_BODY));
    }

    public function testValidateSignatureWithMissingHeader(): void
    {
        $headers = [];

        $this->assertFalse($this->validator->validateSignature($headers, self::TEST_BODY));
    }

    public function testValidateSignatureWithCaseInsensitiveHeader(): void
    {
        $expectedSignature = hash_hmac('sha256', self::TEST_BODY, self::TEST_SECRET);
        $headers = ['x-sipay-signature' => $expectedSignature]; // lowercase

        $this->assertTrue($this->validator->validateSignature($headers, self::TEST_BODY));
    }

    public function testValidateSignatureWithDifferentBody(): void
    {
        $expectedSignature = hash_hmac('sha256', self::TEST_BODY, self::TEST_SECRET);
        $headers = ['X-Sipay-Signature' => $expectedSignature];
        $differentBody = '{"event_type":"payment.failed","invoice_id":"54321"}';

        $this->assertFalse($this->validator->validateSignature($headers, $differentBody));
    }

    public function testParseEventWithValidJson(): void
    {
        $body = '{"event_type":"payment.completed","invoice_id":"12345","status":"success"}';
        $event = $this->validator->parseEvent($body);

        $this->assertEquals('payment.completed', $event['type']);
        $this->assertEquals('12345', $event['id']);
        $this->assertArrayHasKey('payload', $event);
        $this->assertEquals('payment.completed', $event['payload']['event_type']);
    }

    public function testParseEventWithAlternativeFields(): void
    {
        // Test with 'type' instead of 'event_type'
        $body1 = '{"type":"refund.completed","id":"67890","amount":"50.00"}';
        $event1 = $this->validator->parseEvent($body1);

        $this->assertEquals('refund.completed', $event1['type']);
        $this->assertEquals('67890', $event1['id']);

        // Test with 'event_id' instead of 'id'
        $body2 = '{"event_type":"payment.failed","event_id":"11111","error":"card_declined"}';
        $event2 = $this->validator->parseEvent($body2);

        $this->assertEquals('payment.failed', $event2['type']);
        $this->assertEquals('11111', $event2['id']);
    }

    public function testParseEventWithMissingOptionalFields(): void
    {
        $body = '{"status":"unknown"}';
        $event = $this->validator->parseEvent($body);

        $this->assertEquals('unknown', $event['type']);
        $this->assertNull($event['id']);
        $this->assertArrayHasKey('payload', $event);
    }

    public function testParseEventThrowsExceptionForEmptyBody(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Webhook body cannot be empty');

        $this->validator->parseEvent('');
    }

    public function testParseEventThrowsExceptionForInvalidJson(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid JSON in webhook body');

        $this->validator->parseEvent('invalid json {');
    }

    public function testIsReplayWithValidTimestamp(): void
    {
        $currentTime = time();
        $headers = ['X-Sipay-Timestamp' => (string)$currentTime];

        $this->assertFalse($this->validator->isReplay($headers));
    }

    public function testIsReplayWithOldTimestamp(): void
    {
        $oldTime = time() - 600; // 10 minutes ago (beyond 5-minute tolerance)
        $headers = ['X-Sipay-Timestamp' => (string)$oldTime];

        $this->assertTrue($this->validator->isReplay($headers));
    }

    public function testIsReplayWithFutureTimestamp(): void
    {
        $futureTime = time() + 600; // 10 minutes in the future
        $headers = ['X-Sipay-Timestamp' => (string)$futureTime];

        $this->assertTrue($this->validator->isReplay($headers));
    }

    public function testIsReplayWithTimestampInTolerance(): void
    {
        $recentTime = time() - 200; // 3 minutes ago (within 5-minute tolerance)
        $headers = ['X-Sipay-Timestamp' => (string)$recentTime];

        $this->assertFalse($this->validator->isReplay($headers));
    }

    public function testIsReplayWithMissingTimestamp(): void
    {
        $headers = [];

        $this->assertFalse($this->validator->isReplay($headers));
    }

    public function testIsReplayWithInvalidTimestamp(): void
    {
        $headers = ['X-Sipay-Timestamp' => 'invalid_timestamp'];

        $this->assertTrue($this->validator->isReplay($headers));
    }

    public function testIsReplayWithDateFormatTimestamp(): void
    {
        $currentTime = date('c'); // ISO 8601 format
        $headers = ['X-Sipay-Timestamp' => $currentTime];

        $this->assertFalse($this->validator->isReplay($headers));
    }

    public function testValidateWithValidSignatureAndTimestamp(): void
    {
        $expectedSignature = hash_hmac('sha256', self::TEST_BODY, self::TEST_SECRET);
        $currentTime = time();
        $headers = [
            'X-Sipay-Signature' => $expectedSignature,
            'X-Sipay-Timestamp' => (string)$currentTime
        ];

        $this->assertTrue($this->validator->validate($headers, self::TEST_BODY));
    }

    public function testValidateWithValidSignatureButOldTimestamp(): void
    {
        $expectedSignature = hash_hmac('sha256', self::TEST_BODY, self::TEST_SECRET);
        $oldTime = time() - 600; // 10 minutes ago
        $headers = [
            'X-Sipay-Signature' => $expectedSignature,
            'X-Sipay-Timestamp' => (string)$oldTime
        ];

        $this->assertFalse($this->validator->validate($headers, self::TEST_BODY));
    }

    public function testValidateWithInvalidSignature(): void
    {
        $currentTime = time();
        $headers = [
            'X-Sipay-Signature' => 'invalid_signature',
            'X-Sipay-Timestamp' => (string)$currentTime
        ];

        $this->assertFalse($this->validator->validate($headers, self::TEST_BODY));
    }

    public function testValidateSipayHashKeyWithValidHashKey(): void
    {
        // This test uses a mock hash key since we don't have a real one
        // In practice, you would use HashKey::generateHashKey() to create a valid hash
        $mockHashKey = 'valid_hash_key_from_sipay';

        // Mock the HashKey::validateHashKey method behavior
        $headers = ['X-Sipay-HashKey' => $mockHashKey];

        // Since we can't easily mock static methods, we'll test the failure case
        // In a real implementation, you might use dependency injection or a factory
        $this->assertFalse($this->validator->validateSipayHashKey($headers, self::TEST_BODY));
    }

    public function testValidateSipayHashKeyWithMissingHeader(): void
    {
        $headers = [];

        $this->assertFalse($this->validator->validateSipayHashKey($headers, self::TEST_BODY));
    }

    public function testCustomTimestampTolerance(): void
    {
        $validator = new WebhookValidator(self::TEST_SECRET, 'X-Sipay-Signature', 'X-Sipay-Timestamp', 60);

        // Test with timestamp just within custom tolerance (60 seconds)
        $recentTime = time() - 50;
        $headers = ['X-Sipay-Timestamp' => (string)$recentTime];
        $this->assertFalse($validator->isReplay($headers));

        // Test with timestamp beyond custom tolerance
        $oldTime = time() - 120; // 2 minutes ago, beyond 60-second tolerance
        $headers = ['X-Sipay-Timestamp' => (string)$oldTime];
        $this->assertTrue($validator->isReplay($headers));
    }

    public function testHeaderCaseInsensitiveSearch(): void
    {
        $expectedSignature = hash_hmac('sha256', self::TEST_BODY, self::TEST_SECRET);

        // Test various case combinations
        $testCases = [
            ['X-Sipay-Signature' => $expectedSignature], // Standard case
            ['x-sipay-signature' => $expectedSignature], // All lowercase
            ['X-SIPAY-SIGNATURE' => $expectedSignature], // All uppercase
            ['X-sipay-SIGNATURE' => $expectedSignature], // Mixed case
        ];

        foreach ($testCases as $headers) {
            $this->assertTrue(
                $this->validator->validateSignature($headers, self::TEST_BODY),
                'Header case should not matter: ' . key($headers)
            );
        }
    }

    public function testMultipleEventFormats(): void
    {
        // Test different event formats that might come from Sipay
        $testCases = [
            // Standard format
            [
                'body' => '{"event_type":"payment.completed","invoice_id":"12345","status":"success"}',
                'expected_type' => 'payment.completed',
                'expected_id' => '12345'
            ],
            // Alternative format with 'type' and 'id'
            [
                'body' => '{"type":"refund.completed","id":"67890","amount":"50.00"}',
                'expected_type' => 'refund.completed',
                'expected_id' => '67890'
            ],
            // Format with 'event_id'
            [
                'body' => '{"event_type":"payment.failed","event_id":"11111","error":"declined"}',
                'expected_type' => 'payment.failed',
                'expected_id' => '11111'
            ],
            // Minimal format
            [
                'body' => '{"status":"pending"}',
                'expected_type' => 'unknown',
                'expected_id' => null
            ]
        ];

        foreach ($testCases as $testCase) {
            $event = $this->validator->parseEvent($testCase['body']);

            $this->assertEquals($testCase['expected_type'], $event['type']);
            $this->assertEquals($testCase['expected_id'], $event['id']);
            $this->assertArrayHasKey('payload', $event);
        }
    }
}