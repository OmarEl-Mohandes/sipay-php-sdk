<?php

declare(strict_types=1);

namespace Sipay\Resources\Mapper;

use Sipay\Resources\Transaction;
use Sipay\Resources\TransactionList;
use Sipay\TestCase;

class TransactionListMapperTest extends TestCase
{
    public function testMapJsonBodyWithFullData(): void
    {
        $jsonData = [
            'status_code' => 100,
            'status_description' => 'Successful',
            'total_count' => 3,
            'next_page_token' => 'next_page_xyz',
            'previous_page_token' => 'prev_page_abc',
            'transactions' => [
                [
                    'transaction_id' => 'txn_001',
                    'amount' => '100.00',
                    'currency' => 'USD',
                    'status' => 'successful',
                    'transaction_type' => 'Auth'
                ],
                [
                    'transaction_id' => 'txn_002',
                    'amount' => '200.50',
                    'currency' => 'EUR',
                    'status' => 'pending',
                    'transaction_type' => 'PreAuth'
                ],
                [
                    'transaction_id' => 'txn_003',
                    'amount' => '75.25',
                    'currency' => 'GBP',
                    'status' => 'failed',
                    'transaction_type' => 'Auth'
                ]
            ]
        ];

        $transactionList = new TransactionList();
        $mapper = new TransactionListMapper(json_encode($jsonData), $transactionList);

        $result = $mapper->mapJsonBody();

        $this->assertInstanceOf(TransactionList::class, $result);
        $this->assertEquals(3, $result->getTotalCount());
        $this->assertEquals('next_page_xyz', $result->getNextPageToken());
        $this->assertEquals('prev_page_abc', $result->getPreviousPageToken());

        $transactions = $result->getTransactions();
        $this->assertCount(3, $transactions);

        // Test first transaction
        $this->assertInstanceOf(Transaction::class, $transactions[0]);
        $this->assertEquals('txn_001', $transactions[0]->getTransactionId());
        $this->assertEquals(100.00, $transactions[0]->getAmount());
        $this->assertEquals('USD', $transactions[0]->getCurrency());
        $this->assertEquals('successful', $transactions[0]->getStatus());
        $this->assertEquals('Auth', $transactions[0]->getTransactionType());

        // Test second transaction
        $this->assertEquals('txn_002', $transactions[1]->getTransactionId());
        $this->assertEquals(200.50, $transactions[1]->getAmount());
        $this->assertEquals('EUR', $transactions[1]->getCurrency());
        $this->assertEquals('pending', $transactions[1]->getStatus());
        $this->assertEquals('PreAuth', $transactions[1]->getTransactionType());

        // Test third transaction
        $this->assertEquals('txn_003', $transactions[2]->getTransactionId());
        $this->assertEquals(75.25, $transactions[2]->getAmount());
        $this->assertEquals('GBP', $transactions[2]->getCurrency());
        $this->assertEquals('failed', $transactions[2]->getStatus());
        $this->assertEquals('Auth', $transactions[2]->getTransactionType());
    }

    public function testMapJsonBodyWithEmptyTransactions(): void
    {
        $jsonData = [
            'status_code' => 100,
            'status_description' => 'No transactions found',
            'total_count' => 0,
            'next_page_token' => null,
            'previous_page_token' => null,
            'transactions' => []
        ];

        $transactionList = new TransactionList();
        $mapper = new TransactionListMapper(json_encode($jsonData), $transactionList);

        $result = $mapper->mapJsonBody();

        $this->assertEquals(0, $result->getTotalCount());
        $this->assertNull($result->getNextPageToken());
        $this->assertNull($result->getPreviousPageToken());
        $this->assertCount(0, $result->getTransactions());
    }

    public function testMapJsonBodyWithPartialData(): void
    {
        $jsonData = [
            'status_code' => 100,
            'total_count' => 1,
            'transactions' => [
                [
                    'transaction_id' => 'txn_partial',
                    'amount' => '150.75'
                ]
            ]
        ];

        $transactionList = new TransactionList();
        $mapper = new TransactionListMapper(json_encode($jsonData), $transactionList);

        $result = $mapper->mapJsonBody();

        $this->assertEquals(1, $result->getTotalCount());
        $this->assertNull($result->getNextPageToken());
        $this->assertNull($result->getPreviousPageToken());

        $transactions = $result->getTransactions();
        $this->assertCount(1, $transactions);
        $this->assertEquals('txn_partial', $transactions[0]->getTransactionId());
        $this->assertEquals(150.75, $transactions[0]->getAmount());
        $this->assertNull($transactions[0]->getCurrency());
        $this->assertNull($transactions[0]->getStatus());
    }

    public function testMapJsonBodyWithoutTransactions(): void
    {
        $jsonData = [
            'status_code' => 100,
            'status_description' => 'Successful',
            'total_count' => 5,
            'next_page_token' => 'next_token'
        ];

        $transactionList = new TransactionList();
        $mapper = new TransactionListMapper(json_encode($jsonData), $transactionList);

        $result = $mapper->mapJsonBody();

        $this->assertEquals(5, $result->getTotalCount());
        $this->assertEquals('next_token', $result->getNextPageToken());
        $this->assertNull($result->getPreviousPageToken());
        $this->assertCount(0, $result->getTransactions());
    }

    public function testMapJsonBodyWithSingleTransaction(): void
    {
        $jsonData = [
            'status_code' => 100,
            'total_count' => 1,
            'transactions' => [
                [
                    'transaction_id' => 'txn_single',
                    'order_id' => 'order_123',
                    'merchant_order_id' => 'merchant_456',
                    'gateway_id' => 'gateway_789',
                    'customer_id' => 'customer_abc',
                    'transaction_date' => '2024-01-15 14:30:00',
                    'amount' => '299.99',
                    'currency' => 'USD',
                    'status' => 'successful',
                    'transaction_type' => 'Auth',
                    'payment_method' => 'credit_card',
                    'cc_no' => '****9876',
                    'merchant_commission' => '8.99',
                    'user_commission' => '2.99',
                    'total_fees' => '11.98',
                    'settlement_date' => '2024-01-16',
                    'installment' => '1',
                    'card_type' => 'MasterCard',
                    'ref_number' => 'REF789456',
                    'refunded_amount' => '0.00'
                ]
            ]
        ];

        $transactionList = new TransactionList();
        $mapper = new TransactionListMapper(json_encode($jsonData), $transactionList);

        $result = $mapper->mapJsonBody();

        $this->assertEquals(1, $result->getTotalCount());
        $this->assertCount(1, $result->getTransactions());

        $transaction = $result->getTransactions()[0];
        $this->assertEquals('txn_single', $transaction->getTransactionId());
        $this->assertEquals('order_123', $transaction->getOrderId());
        $this->assertEquals('merchant_456', $transaction->getMerchantOrderId());
        $this->assertEquals('gateway_789', $transaction->getGatewayId());
        $this->assertEquals('customer_abc', $transaction->getCustomerId());
        $this->assertEquals('2024-01-15 14:30:00', $transaction->getTransactionDate());
        $this->assertEquals(299.99, $transaction->getAmount());
        $this->assertEquals('USD', $transaction->getCurrency());
        $this->assertEquals('successful', $transaction->getStatus());
        $this->assertEquals('Auth', $transaction->getTransactionType());
        $this->assertEquals('credit_card', $transaction->getPaymentMethod());
        $this->assertEquals('****9876', $transaction->getCcNo());
        $this->assertEquals(8.99, $transaction->getMerchantCommission());
        $this->assertEquals(2.99, $transaction->getUserCommission());
        $this->assertEquals(11.98, $transaction->getTotalFees());
        $this->assertEquals('2024-01-16', $transaction->getSettlementDate());
        $this->assertEquals(1, $transaction->getInstallment());
        $this->assertEquals('MasterCard', $transaction->getCardType());
        $this->assertEquals('REF789456', $transaction->getRefNumber());
        $this->assertEquals(0.00, $transaction->getRefundedAmount());
    }

    public function testMapJsonBodyWithInvalidTransactionsData(): void
    {
        $jsonData = [
            'status_code' => 100,
            'total_count' => 0,
            'transactions' => 'invalid_data' // Not an array
        ];

        $transactionList = new TransactionList();
        $mapper = new TransactionListMapper(json_encode($jsonData), $transactionList);

        $result = $mapper->mapJsonBody();

        $this->assertEquals(0, $result->getTotalCount());
        $this->assertCount(0, $result->getTransactions());
    }
}