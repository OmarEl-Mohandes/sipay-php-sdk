<?php

declare(strict_types=1);

/**
 * Sipay Webhook Listener Sample
 *
 * This sample demonstrates how to securely handle Sipay webhook notifications
 * using the WebhookValidator class. It shows proper signature verification,
 * event parsing, and secure response handling.
 *
 * IMPORTANT SECURITY NOTES:
 * - Always validate webhook signatures before processing events
 * - Use HTTPS endpoints for webhook URLs
 * - Log all webhook attempts for debugging and security monitoring
 * - Return HTTP 200 only for valid, successfully processed webhooks
 * - Return HTTP 400/401 for invalid or rejected webhooks
 */

require_once __DIR__ . '/test_config.php';

use Sipay\WebhookValidator;
use Sipay\Exceptions\InvalidArgumentException;

// Set content type for JSON responses
header('Content-Type: application/json');

// Enable error logging for debugging (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', '0'); // Don't display errors to webhook caller
ini_set('log_errors', '1');

/**
 * Log webhook events for debugging and security monitoring
 */
function logWebhookEvent(string $level, string $message, array $context = []): void
{
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[{$timestamp}] [{$level}] {$message}";

    if (!empty($context)) {
        $logMessage .= ' ' . json_encode($context, JSON_UNESCAPED_SLASHES);
    }

    error_log($logMessage);
}

/**
 * Send JSON response and exit
 */
function sendResponse(int $httpCode, string $status, string $message, array $data = []): void
{
    http_response_code($httpCode);
    echo json_encode([
        'status' => $status,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('c')
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Process payment-related webhook events
 */
function processPaymentEvent(array $event): array
{
    $type = $event['type'];
    $payload = $event['payload'];

    logWebhookEvent('INFO', "Processing payment event: {$type}", [
        'invoice_id' => $event['id'],
        'status' => $payload['status'] ?? null
    ]);

    switch ($type) {
        case 'payment.completed':
        case 'payment_completed':
            // Handle successful payment
            return ['action' => 'payment_completed', 'invoice_id' => $event['id']];

        case 'payment.failed':
        case 'payment_failed':
            // Handle failed payment
            return ['action' => 'payment_failed', 'invoice_id' => $event['id']];

        case 'payment.refunded':
        case 'refund.completed':
            // Handle refund completed
            return ['action' => 'refund_completed', 'invoice_id' => $event['id']];

        default:
            logWebhookEvent('WARNING', "Unknown payment event type: {$type}");
            return ['action' => 'unknown_event', 'type' => $type];
    }
}

// Main webhook handling logic
try {
    // Only accept POST requests
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        logWebhookEvent('WARNING', 'Invalid request method', ['method' => $_SERVER['REQUEST_METHOD']]);
        sendResponse(405, 'error', 'Method not allowed');
    }

    // Get raw request body
    $rawBody = file_get_contents('php://input');
    if (empty($rawBody)) {
        logWebhookEvent('WARNING', 'Empty request body received');
        sendResponse(400, 'error', 'Empty request body');
    }

    // Get HTTP headers (handle both Apache and nginx header formats)
    $headers = [];
    foreach ($_SERVER as $key => $value) {
        if (strpos($key, 'HTTP_') === 0) {
            $header = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($key, 5)))));
            $headers[$header] = $value;
        }
    }

    // Add common headers that might not have HTTP_ prefix
    if (isset($_SERVER['CONTENT_TYPE'])) {
        $headers['Content-Type'] = $_SERVER['CONTENT_TYPE'];
    }

    logWebhookEvent('INFO', 'Webhook request received', [
        'content_length' => strlen($rawBody),
        'headers' => array_keys($headers),
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
    ]);

    // Initialize webhook validator
    // OPTION 1: Use webhook-specific secret (recommended)
    $webhookSecret = defined('WEBHOOK_SECRET') ? WEBHOOK_SECRET : null;

    // OPTION 2: Use API secret from existing configuration
    if (empty($webhookSecret)) {
        // Use the global $sipayOptions from test_config.php or create from constants
        global $sipayOptions;
        if (isset($sipayOptions)) {
            $validator = WebhookValidator::fromSipayOptions($sipayOptions);
        } else {
            // Fallback: create validator with test API secret
            $validator = new WebhookValidator('b46a67571aa1e7ef5641dc3fa6f1712a');
        }
    } else {
        $validator = new WebhookValidator($webhookSecret);
    }

    // Validate webhook signature
    if (!$validator->validateSignature($headers, $rawBody)) {
        logWebhookEvent('ERROR', 'Invalid webhook signature', [
            'signature_header' => $validator->getSignatureHeader(),
            'has_signature' => isset($headers[$validator->getSignatureHeader()])
        ]);
        sendResponse(401, 'error', 'Invalid signature');
    }

    // Check for replay attacks
    if ($validator->isReplay($headers)) {
        logWebhookEvent('ERROR', 'Potential replay attack detected', [
            'timestamp_header' => $validator->getTimestampHeader(),
            'timestamp_value' => $headers[$validator->getTimestampHeader()] ?? null
        ]);
        sendResponse(401, 'error', 'Request timestamp is invalid or too old');
    }

    // Parse webhook event
    try {
        $event = $validator->parseEvent($rawBody);
    } catch (InvalidArgumentException $e) {
        logWebhookEvent('ERROR', 'Failed to parse webhook event', ['error' => $e->getMessage()]);
        sendResponse(400, 'error', 'Invalid event format: ' . $e->getMessage());
    }

    logWebhookEvent('INFO', 'Valid webhook event received', [
        'type' => $event['type'],
        'id' => $event['id']
    ]);

    // Process the event based on type
    $result = processPaymentEvent($event);

    // Log successful processing
    logWebhookEvent('INFO', 'Webhook processed successfully', $result);

    // Return success response
    sendResponse(200, 'success', 'Webhook processed successfully', $result);

} catch (Exception $e) {
    // Log unexpected errors
    logWebhookEvent('ERROR', 'Unexpected error processing webhook', [
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);

    // Return generic error (don't expose internal details)
    sendResponse(500, 'error', 'Internal server error');
}