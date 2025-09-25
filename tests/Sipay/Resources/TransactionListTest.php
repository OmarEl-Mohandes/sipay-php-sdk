<?php

declare(strict_types=1);

namespace Sipay\Resources;

use Sipay\Contracts\HttpClient;
use Sipay\Enums\ExportFormat;
use Sipay\Requests\ListTransactionsRequest;
use Sipay\TestCase;

class TransactionListTest extends TestCase
{
    private $mockHttpClient;
    private $transactionListResource;
    private $options;

    protected function setUp(): void
    {
        $this->mockHttpClient = $this->createMock(HttpClient::class);
        $this->options = $this->createTestOptions();
        $this->transactionListResource = new TransactionList($this->options, $this->mockHttpClient);
    }

    public function testListTransactionsWithSuccessfulResponse(): void
    {
        $request = new ListTransactionsRequest($this->options);
        $request->setStartDate('2024-01-01')
            ->setEndDate('2024-12-31');

        $responseData = [
            'status_code' => 100,
            'status_description' => 'Successful',
            'total_count' => 2,
            'next_page_token' => 'next_token_123',
            'previous_page_token' => null,
            'transactions' => [
                [
                    'transaction_id' => 'txn_001',
                    'order_id' => 'order_001',
                    'merchant_order_id' => 'merchant_001',
                    'amount' => 100.50,
                    'currency' => 'USD',
                    'status' => 'successful',
                    'transaction_type' => 'Auth',
                    'transaction_date' => '2024-01-15 10:30:00',
                ],
                [
                    'transaction_id' => 'txn_002',
                    'order_id' => 'order_002',
                    'merchant_order_id' => 'merchant_002',
                    'amount' => 75.25,
                    'currency' => 'USD',
                    'status' => 'successful',
                    'transaction_type' => 'PreAuth',
                    'transaction_date' => '2024-01-16 14:20:00',
                ],
            ],
        ];

        $this->mockHttpClient
            ->expects($this->once())
            ->method('post')
            ->with(
                $this->stringContains('/api/transactions'),
                $this->anything(),
                $this->anything()
            )
            ->willReturn($this->createMockResponse($responseData));

        $result = $this->transactionListResource->list($request);

        $this->assertInstanceOf(TransactionList::class, $result);
        $this->assertEquals(2, $result->getTotalCount());
        $this->assertEquals('next_token_123', $result->getNextPageToken());
        $this->assertNull($result->getPreviousPageToken());
        $this->assertCount(2, $result->getTransactions());

        $transactions = $result->getTransactions();
        $this->assertEquals('txn_001', $transactions[0]->getTransactionId());
        $this->assertEquals(100.50, $transactions[0]->getAmount());
        $this->assertEquals('txn_002', $transactions[1]->getTransactionId());
        $this->assertEquals(75.25, $transactions[1]->getAmount());
    }

    public function testFilterByStatus(): void
    {
        $transactionList = new TransactionList();

        // Create test transactions
        $transaction1 = new Transaction();
        $transaction1->setTransactionId('txn_001')->setStatus('successful');

        $transaction2 = new Transaction();
        $transaction2->setTransactionId('txn_002')->setStatus('failed');

        $transaction3 = new Transaction();
        $transaction3->setTransactionId('txn_003')->setStatus('successful');

        $transactionList->setTransactions([$transaction1, $transaction2, $transaction3]);

        $successfulTransactions = $transactionList->filterByStatus('successful');

        $this->assertCount(2, $successfulTransactions);
        $this->assertEquals('txn_001', $successfulTransactions[0]->getTransactionId());
        $this->assertEquals('txn_003', $successfulTransactions[2]->getTransactionId());
    }

    public function testFilterByType(): void
    {
        $transactionList = new TransactionList();

        // Create test transactions
        $transaction1 = new Transaction();
        $transaction1->setTransactionId('txn_001')->setTransactionType('Auth');

        $transaction2 = new Transaction();
        $transaction2->setTransactionId('txn_002')->setTransactionType('PreAuth');

        $transaction3 = new Transaction();
        $transaction3->setTransactionId('txn_003')->setTransactionType('Auth');

        $transactionList->setTransactions([$transaction1, $transaction2, $transaction3]);

        $authTransactions = $transactionList->filterByType('Auth');

        $this->assertCount(2, $authTransactions);
        $this->assertEquals('txn_001', $authTransactions[0]->getTransactionId());
        $this->assertEquals('txn_003', $authTransactions[2]->getTransactionId());
    }

    public function testFilterByDateRange(): void
    {
        $transactionList = new TransactionList();

        // Create test transactions
        $transaction1 = new Transaction();
        $transaction1->setTransactionId('txn_001')->setTransactionDate('2024-01-15');

        $transaction2 = new Transaction();
        $transaction2->setTransactionId('txn_002')->setTransactionDate('2024-02-15');

        $transaction3 = new Transaction();
        $transaction3->setTransactionId('txn_003')->setTransactionDate('2024-01-20');

        $transactionList->setTransactions([$transaction1, $transaction2, $transaction3]);

        $filteredTransactions = $transactionList->filterByDateRange('2024-01-01', '2024-01-31');

        $this->assertCount(2, $filteredTransactions);
        $this->assertEquals('txn_001', $filteredTransactions[0]->getTransactionId());
        $this->assertEquals('txn_003', $filteredTransactions[2]->getTransactionId());
    }

    public function testFilterByCustomerId(): void
    {
        $transactionList = new TransactionList();

        // Create test transactions
        $transaction1 = new Transaction();
        $transaction1->setTransactionId('txn_001')->setCustomerId('customer_123');

        $transaction2 = new Transaction();
        $transaction2->setTransactionId('txn_002')->setCustomerId('customer_456');

        $transaction3 = new Transaction();
        $transaction3->setTransactionId('txn_003')->setCustomerId('customer_123');

        $transactionList->setTransactions([$transaction1, $transaction2, $transaction3]);

        $customerTransactions = $transactionList->filterByCustomerId('customer_123');

        $this->assertCount(2, $customerTransactions);
        $this->assertEquals('txn_001', $customerTransactions[0]->getTransactionId());
        $this->assertEquals('txn_003', $customerTransactions[2]->getTransactionId());
    }

    public function testExportToCSV(): void
    {
        $transactionList = new TransactionList();

        // Create test transactions
        $transaction1 = new Transaction();
        $transaction1->setTransactionId('txn_001')
            ->setAmount(100.50)
            ->setCurrency('USD')
            ->setStatus('successful')
            ->setTransactionType('Auth')
            ->setTransactionDate('2024-01-15');

        $transaction2 = new Transaction();
        $transaction2->setTransactionId('txn_002')
            ->setAmount(75.25)
            ->setCurrency('USD')
            ->setStatus('failed')
            ->setTransactionType('PreAuth')
            ->setTransactionDate('2024-01-16');

        $transactionList->setTransactions([$transaction1, $transaction2]);

        $csvOutput = $transactionList->exportToCSV();

        $this->assertIsString($csvOutput);
        $this->assertStringContains('transaction_date', $csvOutput);
        $this->assertStringContains('txn_001', $csvOutput);
        $this->assertStringContains('txn_002', $csvOutput);
        $this->assertStringContains('100.5', $csvOutput);
        $this->assertStringContains('75.25', $csvOutput);

        // Test with custom columns
        $customCsvOutput = $transactionList->exportToCSV(['transaction_id', 'amount', 'status']);

        $this->assertStringContains('transaction_id', $customCsvOutput);
        $this->assertStringContains('amount', $customCsvOutput);
        $this->assertStringContains('status', $customCsvOutput);
        $this->assertStringNotContains('currency', $customCsvOutput);
    }

    public function testExportToJSON(): void
    {
        $transactionList = new TransactionList();

        // Create test transactions
        $transaction1 = new Transaction();
        $transaction1->setTransactionId('txn_001')
            ->setAmount(100.50)
            ->setCurrency('USD')
            ->setStatus('successful');

        $transaction2 = new Transaction();
        $transaction2->setTransactionId('txn_002')
            ->setAmount(75.25)
            ->setCurrency('USD')
            ->setStatus('failed');

        $transactionList->setTransactions([$transaction1, $transaction2]);

        $jsonOutput = $transactionList->exportToJSON();

        $this->assertIsString($jsonOutput);

        $decodedData = json_decode($jsonOutput, true);
        $this->assertIsArray($decodedData);
        $this->assertCount(2, $decodedData);
        $this->assertEquals('txn_001', $decodedData[0]['transaction_id']);
        $this->assertEquals(100.50, $decodedData[0]['amount']);
        $this->assertEquals('txn_002', $decodedData[1]['transaction_id']);
        $this->assertEquals(75.25, $decodedData[1]['amount']);

        // Test with custom columns
        $customJsonOutput = $transactionList->exportToJSON(['transaction_id', 'amount']);

        $customDecodedData = json_decode($customJsonOutput, true);
        $this->assertArrayHasKey('transaction_id', $customDecodedData[0]);
        $this->assertArrayHasKey('amount', $customDecodedData[0]);
        $this->assertArrayNotHasKey('currency', $customDecodedData[0]);
    }

    public function testExportWithFormat(): void
    {
        $transactionList = new TransactionList();

        $transaction1 = new Transaction();
        $transaction1->setTransactionId('txn_001')->setAmount(100.50);

        $transactionList->setTransactions([$transaction1]);

        $csvOutput = $transactionList->export(ExportFormat::CSV);
        $this->assertIsString($csvOutput);
        $this->assertStringContains('txn_001', $csvOutput);

        $jsonOutput = $transactionList->export(ExportFormat::JSON);
        $this->assertIsString($jsonOutput);
        $decodedData = json_decode($jsonOutput, true);
        $this->assertEquals('txn_001', $decodedData[0]['transaction_id']);

        // Test invalid format
        $this->expectException(\InvalidArgumentException::class);
        $transactionList->export('invalid_format');
    }

    public function testGetSummary(): void
    {
        $transactionList = new TransactionList();

        // Create test transactions
        $transaction1 = new Transaction();
        $transaction1->setAmount(100.00)
            ->setTotalFees(5.00)
            ->setStatus('successful')
            ->setTransactionType('Auth');

        $transaction2 = new Transaction();
        $transaction2->setAmount(200.00)
            ->setTotalFees(10.00)
            ->setStatus('successful')
            ->setTransactionType('PreAuth');

        $transaction3 = new Transaction();
        $transaction3->setAmount(50.00)
            ->setTotalFees(2.50)
            ->setStatus('failed')
            ->setTransactionType('Auth');

        $transactionList->setTransactions([$transaction1, $transaction2, $transaction3]);

        $summary = $transactionList->getSummary();

        $this->assertEquals(3, $summary['total_transactions']);
        $this->assertEquals(350.00, $summary['total_amount']);
        $this->assertEquals(17.50, $summary['total_fees']);
        $this->assertEquals(['successful' => 2, 'failed' => 1], $summary['status_breakdown']);
        $this->assertEquals(['Auth' => 2, 'PreAuth' => 1], $summary['type_breakdown']);
    }

    public function testGetPaginated(): void
    {
        $request = new ListTransactionsRequest($this->options);

        $responseData = [
            'status_code' => 100,
            'status_description' => 'Successful',
            'total_count' => 5,
            'next_page_token' => 'next_token',
            'previous_page_token' => 'prev_token',
            'transactions' => [
                [
                    'transaction_id' => 'txn_001',
                    'amount' => 100.00,
                ],
            ],
        ];

        $this->mockHttpClient
            ->expects($this->once())
            ->method('post')
            ->willReturn($this->createMockResponse($responseData));

        $paginatedResult = $this->transactionListResource->getPaginated($request);

        $this->assertIsArray($paginatedResult);
        $this->assertArrayHasKey('transactions', $paginatedResult);
        $this->assertArrayHasKey('total_count', $paginatedResult);
        $this->assertArrayHasKey('has_next_page', $paginatedResult);
        $this->assertArrayHasKey('has_previous_page', $paginatedResult);
        $this->assertArrayHasKey('next_page_token', $paginatedResult);
        $this->assertArrayHasKey('previous_page_token', $paginatedResult);

        $this->assertEquals(5, $paginatedResult['total_count']);
        $this->assertTrue($paginatedResult['has_next_page']);
        $this->assertTrue($paginatedResult['has_previous_page']);
        $this->assertEquals('next_token', $paginatedResult['next_page_token']);
        $this->assertEquals('prev_token', $paginatedResult['previous_page_token']);
    }

    public function testTransactionListGettersSetters(): void
    {
        $transactionList = new TransactionList();

        $transaction1 = new Transaction();
        $transaction1->setTransactionId('txn_001');

        $transactionList->setTotalCount(10)
            ->setNextPageToken('next_token')
            ->setPreviousPageToken('prev_token')
            ->setTransactions([$transaction1]);

        $this->assertEquals(10, $transactionList->getTotalCount());
        $this->assertEquals('next_token', $transactionList->getNextPageToken());
        $this->assertEquals('prev_token', $transactionList->getPreviousPageToken());
        $this->assertCount(1, $transactionList->getTransactions());

        // Test addTransaction
        $transaction2 = new Transaction();
        $transaction2->setTransactionId('txn_002');

        $transactionList->addTransaction($transaction2);
        $this->assertCount(2, $transactionList->getTransactions());
    }
}