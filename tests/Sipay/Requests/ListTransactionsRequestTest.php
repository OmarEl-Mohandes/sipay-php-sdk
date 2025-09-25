<?php

declare(strict_types=1);

namespace Sipay\Requests;

use Sipay\Enums\TransactionStatus;
use Sipay\Enums\TransactionType;
use Sipay\TestCase;

class ListTransactionsRequestTest extends TestCase
{
    public function testListTransactionsRequestWithAllFilters(): void
    {
        $options = $this->createTestOptions();
        $request = new ListTransactionsRequest($options);

        $request->setStartDate('2024-01-01')
            ->setEndDate('2024-12-31')
            ->setStatus(TransactionStatus::SUCCESSFUL)
            ->setTransactionType(TransactionType::AUTH)
            ->setCustomerId('customer_123')
            ->setMerchantOrderId('order_456')
            ->setLimit(50)
            ->setOffset(0);

        $this->assertEquals('2024-01-01', $request->getStartDate());
        $this->assertEquals('2024-12-31', $request->getEndDate());
        $this->assertEquals(TransactionStatus::SUCCESSFUL, $request->getStatus());
        $this->assertEquals(TransactionType::AUTH, $request->getTransactionType());
        $this->assertEquals('customer_123', $request->getCustomerId());
        $this->assertEquals('order_456', $request->getMerchantOrderId());
        $this->assertEquals(50, $request->getLimit());
        $this->assertEquals(0, $request->getOffset());
    }

    public function testListTransactionsRequestJsonObject(): void
    {
        $options = $this->createTestOptions();
        $request = new ListTransactionsRequest($options);

        $request->setStartDate('2024-01-01')
            ->setEndDate('2024-12-31')
            ->setStatus(TransactionStatus::SUCCESSFUL)
            ->setLimit(25);

        $jsonObject = $request->getJsonObject();

        $this->assertIsObject($jsonObject);
        $this->assertEquals('test_merchant_key', $jsonObject->merchant_key);
        $this->assertEquals('2024-01-01', $jsonObject->start_date);
        $this->assertEquals('2024-12-31', $jsonObject->end_date);
        $this->assertEquals(TransactionStatus::SUCCESSFUL, $jsonObject->status);
        $this->assertEquals(25, $jsonObject->limit);
        $this->assertNotEmpty($jsonObject->hash_key);
    }

    public function testListTransactionsRequestPKIString(): void
    {
        $options = $this->createTestOptions();
        $request = new ListTransactionsRequest($options);

        $request->setStartDate('2024-01-01')
            ->setCustomerId('customer_123');

        $pkiString = $request->toPKIRequestString();

        $this->assertIsString($pkiString);
        $this->assertStringContains('merchant_key=test_merchant_key', $pkiString);
        $this->assertStringContains('start_date=2024-01-01', $pkiString);
        $this->assertStringContains('customer_id=customer_123', $pkiString);
        $this->assertStringContains('hash_key=', $pkiString);
    }

    public function testHashKeyGeneration(): void
    {
        $options = $this->createTestOptions();
        $request = new ListTransactionsRequest($options);

        $request->setStartDate('2024-01-01')
            ->setEndDate('2024-12-31')
            ->setStatus(TransactionStatus::SUCCESSFUL);

        $hashKeyParts = $request->generateHashKeyParts();

        $expectedParts = [
            'test_merchant_key',
            '2024-01-01',
            '2024-12-31',
            TransactionStatus::SUCCESSFUL
        ];

        $this->assertEquals($expectedParts, $hashKeyParts);
    }

    public function testOptionalFields(): void
    {
        $options = $this->createTestOptions();
        $request = new ListTransactionsRequest($options);

        // Test with no optional fields set
        $jsonObject = $request->getJsonObject();

        $this->assertEquals('test_merchant_key', $jsonObject->merchant_key);
        $this->assertNotEmpty($jsonObject->hash_key);

        // These fields should not exist when not set
        $this->assertObjectNotHasAttribute('start_date', $jsonObject);
        $this->assertObjectNotHasAttribute('end_date', $jsonObject);
        $this->assertObjectNotHasAttribute('status', $jsonObject);
        $this->assertObjectNotHasAttribute('transaction_type', $jsonObject);
        $this->assertObjectNotHasAttribute('customer_id', $jsonObject);
        $this->assertObjectNotHasAttribute('merchant_order_id', $jsonObject);
        $this->assertObjectNotHasAttribute('limit', $jsonObject);
        $this->assertObjectNotHasAttribute('offset', $jsonObject);
    }
}