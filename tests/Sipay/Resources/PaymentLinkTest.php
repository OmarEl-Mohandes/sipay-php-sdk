<?php

declare(strict_types=1);

namespace Sipay\Resources;

use Sipay\Enums\ResponseStatusCode;
use Sipay\TestCase;

class PaymentLinkTest extends TestCase
{
    private $mockHttpClient;

    private $paymentLinkResource;

    private $options;

    protected function setUp(): void
    {
        $this->mockHttpClient = $this->createMockHttpClient();
        $this->options = $this->createTestOptions();

        $mockToken = $this->createMock(Token::class);
        $mockToken->method('getToken')->willReturn('test_token_123');
        $mockToken->method('getStatusCode')->willReturn(100);

        $this->paymentLinkResource = $this->getMockBuilder(PaymentLink::class)
            ->setConstructorArgs([$this->options, $this->mockHttpClient])
            ->onlyMethods(['getAuthenticationToken'])
            ->getMock();

        $this->paymentLinkResource->method('getAuthenticationToken')->willReturn($mockToken);
    }

    public function testCreateWithSuccessfulResponse(): void
    {
        $params = [
            'amount' => 1000,
            'currency' => 'TRY',
            'description' => 'Test payment link',
            'installments' => 1,
            'invoice_id' => 'test-invoice-123',
            'customer' => [
                'name' => 'John',
                'surname' => 'Doe'
            ],
            'redirect_urls' => [
                'return_url' => 'https://example.com/return',
                'cancel_url' => 'https://example.com/cancel'
            ],
            'billing' => [
                'address1' => 'Test Address 1',
                'city' => 'Istanbul',
                'country' => 'TURKEY',
                'email' => 'test@example.com',
                'phone' => '905555555555'
            ],
            'items' => [
                [
                    'name' => 'Test Product',
                    'price' => 1000,
                    'quantity' => 1,
                    'description' => 'Test product description'
                ]
            ]
        ];

        $this->mockHttpClient
            ->expects($this->once())
            ->method('post')
            ->with(
                $this->stringContains('/purchase/link'),
                $this->anything(),
                $this->anything()
            )
            ->willReturn($this->createMockResponse([
                'status_code' => ResponseStatusCode::SUCCESS,
                'success_message' => 'Payment link created successfully',
                'link' => 'https://example.com/pay/test-link-123',
                'order_id' => 'order-123',
            ]));

        $result = $this->paymentLinkResource->create($params);

        $this->assertInstanceOf(PaymentLink::class, $result);
        $this->assertEquals('https://example.com/pay/test-link-123', $result->getLink());
        $this->assertEquals('Payment link created successfully', $result->getSuccessMessage());
        $this->assertEquals('order-123', $result->getOrderId());
    }

    public function testCreateWithMinimalParameters(): void
    {
        $params = [
            'amount' => 500,
            'currency' => 'TRY',
            'description' => 'Minimal payment link',
            'customer' => [
                'name' => 'Jane',
                'surname' => 'Smith'
            ]
        ];

        $this->mockHttpClient
            ->expects($this->once())
            ->method('post')
            ->with(
                $this->stringContains('/purchase/link'),
                $this->anything(),
                $this->anything()
            )
            ->willReturn($this->createMockResponse([
                'status_code' => ResponseStatusCode::SUCCESS,
                'success_message' => 'Payment link created successfully',
                'link' => 'https://example.com/pay/minimal-link-456',
                'order_id' => 'order-456',
            ]));

        $result = $this->paymentLinkResource->create($params);

        $this->assertInstanceOf(PaymentLink::class, $result);
        $this->assertEquals('https://example.com/pay/minimal-link-456', $result->getLink());
    }

    public function testCreateWithValidationError(): void
    {
        $params = [
            'amount' => 0, // Invalid amount
            'currency' => 'TRY',
            'description' => 'Invalid payment link',
            'customer' => [
                'name' => 'Test',
                'surname' => 'User'
            ]
        ];

        $this->mockHttpClient
            ->expects($this->once())
            ->method('post')
            ->with(
                $this->stringContains('/purchase/link'),
                $this->anything(),
                $this->anything()
            )
            ->willReturn($this->createMockResponse([
                'status_code' => ResponseStatusCode::BASIC_VALIDATION,
                'status_description' => 'Amount must be greater than zero',
            ]));

        $this->expectException(\Sipay\Exceptions\InvalidRequestException::class);
        $this->expectExceptionMessage('Amount must be greater than zero');

        $this->paymentLinkResource->create($params);
    }

    public function testGetWithSuccessfulResponse(): void
    {
        $linkId = 'test-link-123';

        $this->mockHttpClient
            ->expects($this->once())
            ->method('post')
            ->with(
                $this->stringContains('/purchase/link/status'),
                $this->anything(),
                $this->anything()
            )
            ->willReturn($this->createMockResponse([
                'status_code' => ResponseStatusCode::SUCCESS,
                'success_message' => 'Payment link retrieved successfully',
                'link' => 'https://example.com/pay/test-link-123',
                'order_id' => 'order-789',
            ]));

        $result = $this->paymentLinkResource->get($linkId);

        $this->assertInstanceOf(PaymentLink::class, $result);
        $this->assertEquals('https://example.com/pay/test-link-123', $result->getLink());
        $this->assertEquals('Payment link retrieved successfully', $result->getSuccessMessage());
        $this->assertEquals('order-789', $result->getOrderId());
    }

    public function testGetWithNotFoundError(): void
    {
        $linkId = 'non-existent-link';

        $this->mockHttpClient
            ->expects($this->once())
            ->method('post')
            ->with(
                $this->stringContains('/purchase/link/status'),
                $this->anything(),
                $this->anything()
            )
            ->willReturn($this->createMockResponse([
                'status_code' => ResponseStatusCode::TRANSACTION_NOT_FOUND,
                'status_description' => 'Payment link not found',
            ]));

        $this->expectException(\Sipay\Exceptions\InvalidRequestException::class);
        $this->expectExceptionMessage('Payment link not found');

        $this->paymentLinkResource->get($linkId);
    }

    public function testCreateHandlesArrayParametersCorrectly(): void
    {
        $params = [
            'amount' => 2500,
            'currency' => 'USD',
            'description' => 'Complex payment link',
            'installments' => 3,
            'order_type' => 0,
            'transaction_type' => 1,
            'discount' => 100,
            'coupon' => 'SAVE10',
            'customer' => [
                'name' => 'Alice',
                'surname' => 'Johnson'
            ],
            'redirect_urls' => [
                'return_url' => 'https://mystore.com/success',
                'cancel_url' => 'https://mystore.com/cancel'
            ],
            'billing' => [
                'address1' => '123 Main St',
                'address2' => 'Apt 4B',
                'city' => 'New York',
                'postcode' => '10001',
                'state' => 'NY',
                'country' => 'USA',
                'phone' => '1234567890',
                'email' => 'alice@example.com'
            ],
            'items' => [
                [
                    'name' => 'Widget A',
                    'price' => 1500,
                    'quantity' => 1,
                    'description' => 'Premium widget'
                ],
                [
                    'name' => 'Widget B',
                    'price' => 500,
                    'quantity' => 2,
                    'description' => 'Standard widget'
                ]
            ]
        ];

        $this->mockHttpClient
            ->expects($this->once())
            ->method('post')
            ->with(
                $this->stringContains('/purchase/link'),
                $this->anything(),
                $this->anything()
            )
            ->willReturn($this->createMockResponse([
                'status_code' => ResponseStatusCode::SUCCESS,
                'success_message' => 'Complex payment link created',
                'link' => 'https://example.com/pay/complex-link-999',
                'order_id' => 'order-999',
            ]));

        $result = $this->paymentLinkResource->create($params);

        $this->assertInstanceOf(PaymentLink::class, $result);
        $this->assertEquals('https://example.com/pay/complex-link-999', $result->getLink());
        $this->assertEquals('Complex payment link created', $result->getSuccessMessage());
    }

    public function testCreateGeneratesInvoiceIdWhenNotProvided(): void
    {
        $params = [
            'amount' => 750,
            'currency' => 'EUR',
            'description' => 'Auto-generated invoice ID test',
            'customer' => [
                'name' => 'Bob',
                'surname' => 'Wilson'
            ]
        ];

        $this->mockHttpClient
            ->expects($this->once())
            ->method('post')
            ->with(
                $this->stringContains('/purchase/link'),
                $this->callback(function ($data) {
                    // Verify that an invoice ID was generated
                    $decodedData = json_decode($data, true);
                    return isset($decodedData['invoice']) &&
                           strpos($decodedData['invoice'], '"invoice_id":"invoice-') !== false;
                }),
                $this->anything()
            )
            ->willReturn($this->createMockResponse([
                'status_code' => ResponseStatusCode::SUCCESS,
                'success_message' => 'Payment link with auto-generated ID created',
                'link' => 'https://example.com/pay/auto-id-link',
                'order_id' => 'order-auto-123',
            ]));

        $result = $this->paymentLinkResource->create($params);

        $this->assertInstanceOf(PaymentLink::class, $result);
        $this->assertEquals('https://example.com/pay/auto-id-link', $result->getLink());
    }
}