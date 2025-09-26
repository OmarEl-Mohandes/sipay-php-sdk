<?php

declare(strict_types=1);

namespace Sipay\Resources;

use Sipay\Requests\RetrieveTransactionListRequest;
use Sipay\TestCase;

class TransactionListTest extends TestCase
{
    private TransactionList $transactionList;

    public function setUp(): void
    {
        parent::setUp();

        $httpClient = $this->createMockHttpClient();
        $this->transactionList = new TransactionList($this->createTestOptions(), $httpClient);
    }

    public function testCanSetAndGetAllProperties(): void
    {
        $transactions = [new TransactionItem(), new TransactionItem()];
        $totalCount = 150;
        $currentPage = 2;
        $totalPages = 5;
        $pageSize = 30;
        $hasNextPage = true;
        $hasPreviousPage = true;

        $result = $this->transactionList
            ->setTransactions($transactions)
            ->setTotalCount($totalCount)
            ->setCurrentPage($currentPage)
            ->setTotalPages($totalPages)
            ->setPageSize($pageSize)
            ->setHasNextPage($hasNextPage)
            ->setHasPreviousPage($hasPreviousPage);

        $this->assertSame($this->transactionList, $result);
        $this->assertEquals($transactions, $this->transactionList->getTransactions());
        $this->assertEquals($totalCount, $this->transactionList->getTotalCount());
        $this->assertEquals($currentPage, $this->transactionList->getCurrentPage());
        $this->assertEquals($totalPages, $this->transactionList->getTotalPages());
        $this->assertEquals($pageSize, $this->transactionList->getPageSize());
        $this->assertEquals($hasNextPage, $this->transactionList->getHasNextPage());
        $this->assertEquals($hasPreviousPage, $this->transactionList->getHasPreviousPage());
    }

    public function testAllGettersReturnNullByDefault(): void
    {
        $transactionList = new TransactionList($this->createTestOptions());

        $this->assertEquals([], $transactionList->getTransactions());
        $this->assertNull($transactionList->getTotalCount());
        $this->assertNull($transactionList->getCurrentPage());
        $this->assertNull($transactionList->getTotalPages());
        $this->assertNull($transactionList->getPageSize());
        $this->assertNull($transactionList->getHasNextPage());
        $this->assertNull($transactionList->getHasPreviousPage());
    }

    public function testRetrieveWithSuccessfulResponse(): void
    {
        $responseData = [
            'status_code' => 100,
            'status_description' => 'Success',
            'total_count' => 2,
            'current_page' => 1,
            'total_pages' => 1,
            'page_size' => 50,
            'has_next_page' => false,
            'has_previous_page' => false,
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
        ];

        $response = $this->createMockResponse($responseData);
        $httpClient = $this->createMockHttpClient();
        $httpClient->expects($this->once())
            ->method('post')
            ->willReturn($response);

        $transactionList = new TransactionList($this->createTestOptions(), $httpClient);
        $request = new RetrieveTransactionListRequest($this->createTestOptions());

        $result = $transactionList->retrieve($request);

        $this->assertInstanceOf(TransactionList::class, $result);
        $this->assertEquals(2, $result->getTotalCount());
        $this->assertEquals(1, $result->getCurrentPage());
        $this->assertEquals(1, $result->getTotalPages());
        $this->assertEquals(50, $result->getPageSize());
        $this->assertFalse($result->getHasNextPage());
        $this->assertFalse($result->getHasPreviousPage());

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

        $secondTransaction = $transactions[1];
        $this->assertEquals('txn_124', $secondTransaction->getTransactionId());
        $this->assertEquals('refund', $secondTransaction->getTransactionType());
    }
}