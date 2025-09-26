<?php

declare(strict_types=1);

namespace Sipay\Requests;

use Sipay\TestCase;

class RetrieveTransactionListRequestTest extends TestCase
{
    private RetrieveTransactionListRequest $request;

    public function setUp(): void
    {
        parent::setUp();
        $this->request = new RetrieveTransactionListRequest($this->createTestOptions());
    }

    public function testCanSetAndGetAllProperties(): void
    {
        $customerId = 'customer123';
        $startDate = '2024-01-01';
        $endDate = '2024-01-31';
        $status = 1;
        $transactionType = 'payment';
        $paymentStatus = 1;
        $page = 1;
        $limit = 50;
        $orderId = 'order123';
        $invoiceId = 'invoice123';
        $minAmount = 10.50;
        $maxAmount = 500.75;
        $currency = 'TRY';

        $this->request
            ->setCustomerId($customerId)
            ->setStartDate($startDate)
            ->setEndDate($endDate)
            ->setStatus($status)
            ->setTransactionType($transactionType)
            ->setPaymentStatus($paymentStatus)
            ->setPage($page)
            ->setLimit($limit)
            ->setOrderId($orderId)
            ->setInvoiceId($invoiceId)
            ->setMinAmount($minAmount)
            ->setMaxAmount($maxAmount)
            ->setCurrency($currency);

        $this->assertEquals($customerId, $this->request->getCustomerId());
        $this->assertEquals($startDate, $this->request->getStartDate());
        $this->assertEquals($endDate, $this->request->getEndDate());
        $this->assertEquals($status, $this->request->getStatus());
        $this->assertEquals($transactionType, $this->request->getTransactionType());
        $this->assertEquals($paymentStatus, $this->request->getPaymentStatus());
        $this->assertEquals($page, $this->request->getPage());
        $this->assertEquals($limit, $this->request->getLimit());
        $this->assertEquals($orderId, $this->request->getOrderId());
        $this->assertEquals($invoiceId, $this->request->getInvoiceId());
        $this->assertEquals($minAmount, $this->request->getMinAmount());
        $this->assertEquals($maxAmount, $this->request->getMaxAmount());
        $this->assertEquals($currency, $this->request->getCurrency());
    }

    public function testGenerateHashKeyParts(): void
    {
        $this->request
            ->setCustomerId('customer123')
            ->setStartDate('2024-01-01')
            ->setEndDate('2024-01-31');

        $hashKeyParts = $this->request->generateHashKeyParts();

        $this->assertEquals([
            'test_merchant_key',
            'customer123',
            '2024-01-01',
            '2024-01-31',
        ], $hashKeyParts);
    }

    public function testGenerateHashKeyPartsWithNullValues(): void
    {
        $hashKeyParts = $this->request->generateHashKeyParts();

        $this->assertEquals([
            'test_merchant_key',
            '',
            '',
            '',
        ], $hashKeyParts);
    }

    public function testGetJsonObjectWithAllParameters(): void
    {
        $this->request
            ->setCustomerId('customer123')
            ->setStartDate('2024-01-01')
            ->setEndDate('2024-01-31')
            ->setStatus(1)
            ->setTransactionType('payment')
            ->setPaymentStatus(1)
            ->setPage(1)
            ->setLimit(50)
            ->setOrderId('order123')
            ->setInvoiceId('invoice123')
            ->setMinAmount(10.50)
            ->setMaxAmount(500.75)
            ->setCurrency('TRY');

        $jsonObject = $this->request->getJsonObject();

        $this->assertEquals('test_merchant_key', $jsonObject->merchant_key);
        $this->assertEquals('customer123', $jsonObject->customer_id);
        $this->assertEquals('2024-01-01', $jsonObject->start_date);
        $this->assertEquals('2024-01-31', $jsonObject->end_date);
        $this->assertEquals(1, $jsonObject->status);
        $this->assertEquals('payment', $jsonObject->transaction_type);
        $this->assertEquals(1, $jsonObject->payment_status);
        $this->assertEquals(1, $jsonObject->page);
        $this->assertEquals(50, $jsonObject->limit);
        $this->assertEquals('order123', $jsonObject->order_id);
        $this->assertEquals('invoice123', $jsonObject->invoice_id);
        $this->assertEquals(10.50, $jsonObject->min_amount);
        $this->assertEquals(500.75, $jsonObject->max_amount);
        $this->assertEquals('TRY', $jsonObject->currency);
        $this->assertNotEmpty($jsonObject->hash_key);
    }

    public function testGetJsonObjectWithMinimalParameters(): void
    {
        $jsonObject = $this->request->getJsonObject();

        $this->assertEquals('test_merchant_key', $jsonObject->merchant_key);
        $this->assertNotEmpty($jsonObject->hash_key);

        // Check that null values are not included
        $this->assertObjectNotHasAttribute('customer_id', $jsonObject);
        $this->assertObjectNotHasAttribute('start_date', $jsonObject);
        $this->assertObjectNotHasAttribute('end_date', $jsonObject);
        $this->assertObjectNotHasAttribute('status', $jsonObject);
        $this->assertObjectNotHasAttribute('transaction_type', $jsonObject);
        $this->assertObjectNotHasAttribute('payment_status', $jsonObject);
    }

    public function testToPKIRequestString(): void
    {
        $this->request
            ->setCustomerId('customer123')
            ->setStartDate('2024-01-01')
            ->setEndDate('2024-01-31');

        $requestString = $this->request->toPKIRequestString();

        $this->assertIsString($requestString);
        $this->assertStringContains('merchant_key=test_merchant_key', $requestString);
        $this->assertStringContains('customer_id=customer123', $requestString);
        $this->assertStringContains('start_date=2024-01-01', $requestString);
        $this->assertStringContains('end_date=2024-01-31', $requestString);
        $this->assertStringContains('hash_key=', $requestString);
    }

    public function testToPKIRequestStringWithMinimalParameters(): void
    {
        $requestString = $this->request->toPKIRequestString();

        $this->assertIsString($requestString);
        $this->assertStringContains('merchant_key=test_merchant_key', $requestString);
        $this->assertStringContains('hash_key=', $requestString);

        // Check that null values are not included
        $this->assertStringNotContains('customer_id=', $requestString);
        $this->assertStringNotContains('start_date=', $requestString);
        $this->assertStringNotContains('end_date=', $requestString);
    }

    public function testAllGettersReturnNullByDefault(): void
    {
        $request = new RetrieveTransactionListRequest($this->createTestOptions());

        $this->assertNull($request->getCustomerId());
        $this->assertNull($request->getStartDate());
        $this->assertNull($request->getEndDate());
        $this->assertNull($request->getStatus());
        $this->assertNull($request->getTransactionType());
        $this->assertNull($request->getPaymentStatus());
        $this->assertNull($request->getPage());
        $this->assertNull($request->getLimit());
        $this->assertNull($request->getOrderId());
        $this->assertNull($request->getInvoiceId());
        $this->assertNull($request->getMinAmount());
        $this->assertNull($request->getMaxAmount());
        $this->assertNull($request->getCurrency());
    }
}