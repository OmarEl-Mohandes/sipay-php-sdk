<?php

declare(strict_types=1);

namespace Sipay;

use Sipay\Resources\TransactionList;

class SipayTransactionListIntegrationTest extends TestCase
{
    private Sipay $sipay;

    public function setUp(): void
    {
        parent::setUp();
        $this->sipay = new Sipay($this->createTestOptions());
    }

    public function testTransactionListResourceReturnsCorrectInstance(): void
    {
        $transactionList = $this->sipay->transactionListResource();

        $this->assertInstanceOf(TransactionList::class, $transactionList);
    }

    public function testTransactionListResourceUsesCorrectOptions(): void
    {
        $options = $this->createTestOptions();
        $sipay = new Sipay($options);
        $transactionList = $sipay->transactionListResource();

        $this->assertEquals($options, $transactionList->getOptions());
    }

    public function testCanCreateMultipleTransactionListResources(): void
    {
        $transactionList1 = $this->sipay->transactionListResource();
        $transactionList2 = $this->sipay->transactionListResource();

        // Should be different instances
        $this->assertNotSame($transactionList1, $transactionList2);
        // But should have same options
        $this->assertEquals($transactionList1->getOptions(), $transactionList2->getOptions());
    }

    public function testTransactionListResourceInheritsFromSipayResource(): void
    {
        $transactionList = $this->sipay->transactionListResource();

        $this->assertInstanceOf(SipayResource::class, $transactionList);
    }
}