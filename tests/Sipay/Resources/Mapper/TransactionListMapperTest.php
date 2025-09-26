<?php

declare(strict_types=1);

namespace Sipay\Resources\Mapper;

use Sipay\Resources\TransactionList;
use Sipay\TestCase;

class TransactionListMapperTest extends TestCase
{
    private TransactionListMapper $mapper;
    private TransactionList $resource;

    public function setUp(): void
    {
        parent::setUp();
        $this->resource = new TransactionList($this->createTestOptions());
        $this->mapper = new TransactionListMapper('', $this->resource);
    }

    public function testMapJsonBodyWithCompleteData(): void
    {
        $jsonBody = json_decode(json_encode([
            'total_count' => 150,
            'current_page' => 2,
            'total_pages' => 5,
            'page_size' => 30,
            'has_next_page' => true,
            'has_previous_page' => true,
            'transactions' => [
                [
                    'transaction_id' => 'txn_123',
                    'order_id' => 'order_123',
                    'invoice_id' => 'inv_123',
                    'customer_id' => 'cust_123',
                    'amount' => 100.50,
                    'currency' => 'TRY',
                    'status' => 1,
                    'transaction_type' => 'payment',
                    'payment_status' => 1,
                    'payment_method' => 'credit_card',
                    'card_number' => '****1234',
                    'card_type' => 'Visa',
                    'transaction_date' => '2024-01-15 10:30:00',
                    'settlement_date' => '2024-01-16',
                    'merchant_commission' => 5.25,
                    'user_commission' => 2.10,
                    'total_refunded_amount' => 0.0,
                    'installment' => 3,
                    'message' => 'Success',
                    'ref_number' => 'REF123456',
                ],
                [
                    'transaction_id' => 'txn_124',
                    'order_id' => 'order_124',
                    'invoice_id' => 'inv_124',
                    'customer_id' => 'cust_124',
                    'amount' => 250.75,
                    'currency' => 'TRY',
                    'status' => 1,
                    'transaction_type' => 'refund',
                    'payment_status' => 1,
                ],
            ],
        ]));

        $mapper = new TransactionListMapper(json_encode($jsonBody), $this->resource);
        $result = $mapper->mapJsonBody();

        $this->assertInstanceOf(TransactionList::class, $result);
        $this->assertEquals(150, $result->getTotalCount());
        $this->assertEquals(2, $result->getCurrentPage());
        $this->assertEquals(5, $result->getTotalPages());
        $this->assertEquals(30, $result->getPageSize());
        $this->assertTrue($result->getHasNextPage());
        $this->assertTrue($result->getHasPreviousPage());

        $transactions = $result->getTransactions();
        $this->assertCount(2, $transactions);

        $firstTransaction = $transactions[0];
        $this->assertEquals('txn_123', $firstTransaction->getTransactionId());
        $this->assertEquals('order_123', $firstTransaction->getOrderId());
        $this->assertEquals('inv_123', $firstTransaction->getInvoiceId());
        $this->assertEquals('cust_123', $firstTransaction->getCustomerId());
        $this->assertEquals(100.50, $firstTransaction->getAmount());
        $this->assertEquals('TRY', $firstTransaction->getCurrency());
        $this->assertEquals(1, $firstTransaction->getStatus());
        $this->assertEquals('payment', $firstTransaction->getTransactionType());
        $this->assertEquals(1, $firstTransaction->getPaymentStatus());
        $this->assertEquals('credit_card', $firstTransaction->getPaymentMethod());
        $this->assertEquals('****1234', $firstTransaction->getCardNumber());
        $this->assertEquals('Visa', $firstTransaction->getCardType());
        $this->assertEquals('2024-01-15 10:30:00', $firstTransaction->getTransactionDate());
        $this->assertEquals('2024-01-16', $firstTransaction->getSettlementDate());
        $this->assertEquals(5.25, $firstTransaction->getMerchantCommission());
        $this->assertEquals(2.10, $firstTransaction->getUserCommission());
        $this->assertEquals(0.0, $firstTransaction->getTotalRefundedAmount());
        $this->assertEquals(3, $firstTransaction->getInstallment());
        $this->assertEquals('Success', $firstTransaction->getMessage());
        $this->assertEquals('REF123456', $firstTransaction->getRefNumber());

        $secondTransaction = $transactions[1];
        $this->assertEquals('txn_124', $secondTransaction->getTransactionId());
        $this->assertEquals('refund', $secondTransaction->getTransactionType());
        // Second transaction only has minimal data, so others should be null
        $this->assertNull($secondTransaction->getPaymentMethod());
        $this->assertNull($secondTransaction->getCardNumber());
    }

    public function testMapJsonBodyWithMinimalData(): void
    {
        $jsonBody = json_decode(json_encode([
            'transactions' => [],
        ]));

        $mapper = new TransactionListMapper(json_encode($jsonBody), $this->resource);
        $result = $mapper->mapJsonBody();

        $this->assertInstanceOf(TransactionList::class, $result);
        $this->assertNull($result->getTotalCount());
        $this->assertNull($result->getCurrentPage());
        $this->assertNull($result->getTotalPages());
        $this->assertNull($result->getPageSize());
        $this->assertNull($result->getHasNextPage());
        $this->assertNull($result->getHasPreviousPage());
        $this->assertEquals([], $result->getTransactions());
    }

    public function testMapJsonBodyWithEmptyTransactions(): void
    {
        $jsonBody = json_decode(json_encode([
            'total_count' => 0,
            'current_page' => 1,
            'total_pages' => 0,
            'page_size' => 50,
            'has_next_page' => false,
            'has_previous_page' => false,
            'transactions' => [],
        ]));

        $mapper = new TransactionListMapper(json_encode($jsonBody), $this->resource);
        $result = $mapper->mapJsonBody();

        $this->assertEquals(0, $result->getTotalCount());
        $this->assertEquals(1, $result->getCurrentPage());
        $this->assertEquals(0, $result->getTotalPages());
        $this->assertEquals(50, $result->getPageSize());
        $this->assertFalse($result->getHasNextPage());
        $this->assertFalse($result->getHasPreviousPage());
        $this->assertEquals([], $result->getTransactions());
    }

    public function testMapJsonBodyWithoutTransactionsArray(): void
    {
        $jsonBody = json_decode(json_encode([
            'total_count' => 10,
            'current_page' => 1,
        ]));

        $mapper = new TransactionListMapper(json_encode($jsonBody), $this->resource);
        $result = $mapper->mapJsonBody();

        $this->assertEquals(10, $result->getTotalCount());
        $this->assertEquals(1, $result->getCurrentPage());
        $this->assertEquals([], $result->getTransactions()); // Default empty array
    }

    public function testMapJsonBodyWithInvalidTransactionsData(): void
    {
        $jsonBody = json_decode(json_encode([
            'total_count' => 1,
            'transactions' => 'not_an_array', // Invalid data type
        ]));

        $mapper = new TransactionListMapper(json_encode($jsonBody), $this->resource);
        $result = $mapper->mapJsonBody();

        $this->assertEquals(1, $result->getTotalCount());
        $this->assertEquals([], $result->getTransactions()); // Should remain empty
    }
}