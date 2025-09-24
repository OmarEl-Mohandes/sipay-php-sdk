<?php

declare(strict_types=1);

namespace Sipay;

use Sipay\Exceptions\InvalidArgumentException;
use Sipay\Utils\HashKey;

/**
 * WebhookValidator provides secure webhook signature verification and event parsing
 * for Sipay webhook callbacks.
 *
 * This class helps integrators safely accept and process webhook notifications
 * by validating HMAC signatures and parsing webhook events.
 */
class WebhookValidator
{
    private string $webhookSecret;
    private string $signatureHeader;
    private string $timestampHeader;
    private int $timestampTolerance;

    /**
     * Create a new WebhookValidator instance.
     *
     * @param string $webhookSecret The webhook secret key for signature verification
     * @param string $signatureHeader The HTTP header name containing the signature (default: X-Sipay-Signature)
     * @param string $timestampHeader The HTTP header name containing the timestamp (default: X-Sipay-Timestamp)
     * @param int $timestampTolerance Tolerance for timestamp validation in seconds (default: 300 = 5 minutes)
     */
    public function __construct(
        string $webhookSecret,
        string $signatureHeader = 'X-Sipay-Signature',
        string $timestampHeader = 'X-Sipay-Timestamp',
        int $timestampTolerance = 300
    ) {
        if (empty($webhookSecret)) {
            throw new InvalidArgumentException('Webhook secret cannot be empty');
        }

        $this->webhookSecret = $webhookSecret;
        $this->signatureHeader = $signatureHeader;
        $this->timestampHeader = $timestampHeader;
        $this->timestampTolerance = $timestampTolerance;
    }

    /**
     * Create WebhookValidator from SipayOptions using API secret as webhook secret.
     *
     * @param SipayOptions $options Sipay configuration options
     * @param string $signatureHeader The HTTP header name containing the signature
     * @param string $timestampHeader The HTTP header name containing the timestamp
     * @param int $timestampTolerance Tolerance for timestamp validation in seconds
     * @return WebhookValidator
     */
    public static function fromSipayOptions(
        SipayOptions $options,
        string $signatureHeader = 'X-Sipay-Signature',
        string $timestampHeader = 'X-Sipay-Timestamp',
        int $timestampTolerance = 300
    ): self {
        $secret = $options->getApiSecret();
        if (empty($secret)) {
            throw new InvalidArgumentException('API secret is required for webhook validation');
        }

        return new self($secret, $signatureHeader, $timestampHeader, $timestampTolerance);
    }

    /**
     * Validate the webhook signature using HMAC-SHA256.
     *
     * @param array $headers HTTP headers from the webhook request
     * @param string $body Raw request body from the webhook
     * @return bool True if signature is valid, false otherwise
     */
    public function validateSignature(array $headers, string $body): bool
    {
        $signature = $this->getHeaderValue($headers, $this->signatureHeader);
        if (empty($signature)) {
            return false;
        }

        // Remove 'sha256=' prefix if present (common webhook signature format)
        $signature = str_replace('sha256=', '', $signature);

        // Generate expected signature using HMAC-SHA256
        $expectedSignature = hash_hmac('sha256', $body, $this->webhookSecret);

        // Use hash_equals for timing-safe comparison
        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Alternative signature validation using Sipay's HashKey format.
     * This method uses the existing HashKey validation logic for compatibility.
     *
     * @param array $headers HTTP headers from the webhook request
     * @param string $body Raw request body from the webhook
     * @return bool True if signature is valid, false otherwise
     */
    public function validateSipayHashKey(array $headers, string $body): bool
    {
        $hashKey = $this->getHeaderValue($headers, 'X-Sipay-HashKey');
        if (empty($hashKey)) {
            return false;
        }

        try {
            $validated = HashKey::validateHashKey($hashKey, $this->webhookSecret);
            // If validation returns valid data, the hash key is valid
            return !empty($validated[0]) || !empty($validated[1]) || !empty($validated[2]);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Parse and normalize a webhook event from the request body.
     *
     * @param string $body Raw request body JSON
     * @return array Normalized event data with 'type', 'id', and 'payload' keys
     * @throws InvalidArgumentException If the body is not valid JSON
     */
    public function parseEvent(string $body): array
    {
        if (empty($body)) {
            throw new InvalidArgumentException('Webhook body cannot be empty');
        }

        $data = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new InvalidArgumentException('Invalid JSON in webhook body: ' . json_last_error_msg());
        }

        // Normalize the event structure
        $normalized = [
            'type' => $data['event_type'] ?? $data['type'] ?? 'unknown',
            'id' => $data['event_id'] ?? $data['id'] ?? $data['invoice_id'] ?? null,
            'payload' => $data
        ];

        return $normalized;
    }

    /**
     * Check if the webhook request might be a replay attack.
     * This validates the timestamp header if present.
     *
     * @param array $headers HTTP headers from the webhook request
     * @return bool True if the request appears to be a replay, false if it's fresh
     */
    public function isReplay(array $headers): bool
    {
        $timestamp = $this->getHeaderValue($headers, $this->timestampHeader);
        if (empty($timestamp)) {
            // No timestamp header means we can't detect replay - assume it's fresh
            return false;
        }

        $webhookTime = is_numeric($timestamp) ? (int)$timestamp : strtotime($timestamp);
        if ($webhookTime === false || $webhookTime <= 0) {
            // Invalid timestamp format - treat as potential replay
            return true;
        }

        $currentTime = time();
        $timeDiff = abs($currentTime - $webhookTime);

        // If the timestamp is too old or too far in the future, it's likely a replay
        return $timeDiff > $this->timestampTolerance;
    }

    /**
     * Validate both signature and timestamp (replay protection).
     * This is a convenience method that combines signature validation and replay detection.
     *
     * @param array $headers HTTP headers from the webhook request
     * @param string $body Raw request body from the webhook
     * @return bool True if webhook is valid and not a replay, false otherwise
     */
    public function validate(array $headers, string $body): bool
    {
        return $this->validateSignature($headers, $body) && !$this->isReplay($headers);
    }

    /**
     * Get header value with case-insensitive lookup.
     *
     * @param array $headers HTTP headers array
     * @param string $headerName Name of the header to find
     * @return string|null Header value or null if not found
     */
    private function getHeaderValue(array $headers, string $headerName): ?string
    {
        // Try exact match first
        if (isset($headers[$headerName])) {
            return $headers[$headerName];
        }

        // Case-insensitive search
        $headerNameLower = strtolower($headerName);
        foreach ($headers as $key => $value) {
            if (strtolower($key) === $headerNameLower) {
                return $value;
            }
        }

        return null;
    }

    /**
     * Get the configured webhook secret.
     *
     * @return string
     */
    public function getWebhookSecret(): string
    {
        return $this->webhookSecret;
    }

    /**
     * Get the configured signature header name.
     *
     * @return string
     */
    public function getSignatureHeader(): string
    {
        return $this->signatureHeader;
    }

    /**
     * Get the configured timestamp header name.
     *
     * @return string
     */
    public function getTimestampHeader(): string
    {
        return $this->timestampHeader;
    }

    /**
     * Get the configured timestamp tolerance in seconds.
     *
     * @return int
     */
    public function getTimestampTolerance(): int
    {
        return $this->timestampTolerance;
    }
}