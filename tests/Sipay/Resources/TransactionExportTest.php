<?php

declare(strict_types=1);

namespace Sipay\Resources;

use DateTime;
use Sipay\Models\TransactionData;
use Sipay\Requests\TransactionExportRequest;
use Sipay\Resources\TransactionExport;
use Sipay\TestCase;

class TransactionExportTest extends TestCase
{
    private TransactionExport $transactionExport;

    protected function setUp(): void
    {
        parent::setUp();
        $this->transactionExport = new TransactionExport($this->createTestOptions());
    }

    public function testExportToCsv(): void
    {
        $transactions = $this->createTestTransactions();
        $csv = $this->transactionExport->exportToCsv($transactions);

        $this->assertNotEmpty($csv);

        // Check header row
        $lines = explode("\n", $csv);
        $this->assertGreaterThan(0, count($lines));

        $headers = str_getcsv($lines[0]);
        $this->assertContains('transaction_date', $headers);
        $this->assertContains('amount', $headers);
        $this->assertContains('currency', $headers);
        $this->assertContains('merchant_order_id', $headers);

        // Check data rows
        $this->assertGreaterThan(1, count($lines));
        $firstDataRow = str_getcsv($lines[1]);
        $this->assertEquals(count($headers), count($firstDataRow));
    }

    public function testExportToCsvWithSpecificColumns(): void
    {
        $transactions = $this->createTestTransactions();
        $columns = ['transaction_date', 'amount', 'currency'];
        $csv = $this->transactionExport->exportToCsv($transactions, $columns);

        $lines = explode("\n", $csv);
        $headers = str_getcsv($lines[0]);

        $this->assertCount(3, $headers);
        $this->assertEquals(['transaction_date', 'amount', 'currency'], $headers);
    }

    public function testExportToCsvWithEmptyTransactions(): void
    {
        $csv = $this->transactionExport->exportToCsv([]);
        $this->assertEmpty($csv);
    }

    public function testExportToJson(): void
    {
        $transactions = $this->createTestTransactions();
        $json = $this->transactionExport->exportToJson($transactions);

        $this->assertNotEmpty($json);

        $data = json_decode($json, true);
        $this->assertIsArray($data);
        $this->assertArrayHasKey('total_count', $data);
        $this->assertArrayHasKey('transactions', $data);

        $this->assertEquals(count($transactions), $data['total_count']);
        $this->assertCount(count($transactions), $data['transactions']);

        // Check structure of first transaction
        $firstTransaction = $data['transactions'][0];
        $this->assertArrayHasKey('transaction_date', $firstTransaction);
        $this->assertArrayHasKey('amount', $firstTransaction);
        $this->assertArrayHasKey('currency', $firstTransaction);
    }

    public function testExportToJsonWithSpecificColumns(): void
    {
        $transactions = $this->createTestTransactions();
        $columns = ['transaction_date', 'amount', 'currency'];
        $json = $this->transactionExport->exportToJson($transactions, $columns);

        $data = json_decode($json, true);
        $firstTransaction = $data['transactions'][0];

        $this->assertCount(3, $firstTransaction);
        $this->assertArrayHasKey('transaction_date', $firstTransaction);
        $this->assertArrayHasKey('amount', $firstTransaction);
        $this->assertArrayHasKey('currency', $firstTransaction);
        $this->assertArrayNotHasKey('gateway_id', $firstTransaction);
    }

    public function testExportWithCsvFormat(): void
    {
        $request = new TransactionExportRequest($this->createTestOptions());
        $request->setFormat('csv');

        $result = $this->transactionExport->export($request);

        $this->assertNotEmpty($result);
        $this->assertStringContains('transaction_date,amount,currency', $result);
    }

    public function testExportWithJsonFormat(): void
    {
        $request = new TransactionExportRequest($this->createTestOptions());
        $request->setFormat('json');

        $result = $this->transactionExport->export($request);

        $this->assertNotEmpty($result);
        $data = json_decode($result, true);
        $this->assertIsArray($data);
        $this->assertArrayHasKey('total_count', $data);
        $this->assertArrayHasKey('transactions', $data);
    }

    public function testExportWithLimit(): void
    {
        $request = new TransactionExportRequest($this->createTestOptions());
        $request->setFormat('json')->setLimit(2);

        $result = $this->transactionExport->export($request);

        $data = json_decode($result, true);
        $this->assertEquals(2, $data['total_count']);
        $this->assertCount(2, $data['transactions']);
    }

    public function testExportWithStatusFilter(): void
    {
        $request = new TransactionExportRequest($this->createTestOptions());
        $request->setFormat('json')->setTransactionStatus('APPROVED');

        $result = $this->transactionExport->export($request);

        $data = json_decode($result, true);
        foreach ($data['transactions'] as $transaction) {
            $this->assertEquals('APPROVED', $transaction['transaction_status']);
        }
    }

    public function testExportWithCurrencyFilter(): void
    {
        $request = new TransactionExportRequest($this->createTestOptions());
        $request->setFormat('json')->setCurrency('TRY');

        $result = $this->transactionExport->export($request);

        $data = json_decode($result, true);
        $this->assertGreaterThan(0, $data['total_count']);
        foreach ($data['transactions'] as $transaction) {
            $this->assertEquals('TRY', $transaction['currency']);
        }
    }

    public function testExportWithDateRangeFilter(): void
    {
        $request = new TransactionExportRequest($this->createTestOptions());
        $request->setFormat('json')
            ->setStartDate(new DateTime('2024-01-15 00:00:00'))
            ->setEndDate(new DateTime('2024-01-16 23:59:59'));

        $result = $this->transactionExport->export($request);

        $data = json_decode($result, true);
        $this->assertGreaterThan(0, $data['total_count']);

        foreach ($data['transactions'] as $transaction) {
            $transactionDate = new DateTime($transaction['transaction_date']);
            $this->assertGreaterThanOrEqual(new DateTime('2024-01-15 00:00:00'), $transactionDate);
            $this->assertLessThanOrEqual(new DateTime('2024-01-16 23:59:59'), $transactionDate);
        }
    }

    public function testFormatCsvRowWithSpecialCharacters(): void
    {
        $reflection = new \ReflectionClass($this->transactionExport);
        $method = $reflection->getMethod('formatCsvRow');
        $method->setAccessible(true);

        $fields = ['test', 'value with, comma', 'value with "quotes"', null, 'normal'];
        $result = $method->invoke($this->transactionExport, $fields);

        $this->assertEquals('test,"value with, comma","value with ""quotes""",,normal', $result);
    }

    public function testCreateSampleTransactions(): void
    {
        $reflection = new \ReflectionClass($this->transactionExport);
        $method = $reflection->getMethod('createSampleTransactions');
        $method->setAccessible(true);

        $transactions = $method->invoke($this->transactionExport);

        $this->assertIsArray($transactions);
        $this->assertGreaterThan(0, count($transactions));
        $this->assertInstanceOf(TransactionData::class, $transactions[0]);
    }

    public function testApplyFiltersWithMultipleFilters(): void
    {
        $transactions = $this->createTestTransactions();
        $request = new TransactionExportRequest($this->createTestOptions());
        $request->setTransactionStatus('APPROVED')
            ->setCurrency('TRY')
            ->setPaymentMethod('CREDIT_CARD');

        $reflection = new \ReflectionClass($this->transactionExport);
        $method = $reflection->getMethod('applyFilters');
        $method->setAccessible(true);

        $filteredTransactions = $method->invoke($this->transactionExport, $transactions, $request);

        $this->assertIsArray($filteredTransactions);
        foreach ($filteredTransactions as $transaction) {
            $this->assertEquals('APPROVED', $transaction->getTransactionStatus());
            $this->assertEquals('TRY', $transaction->getCurrency());
            $this->assertEquals('CREDIT_CARD', $transaction->getPaymentMethod());
        }
    }

    private function createTestTransactions(): array
    {
        $transactions = [];

        $transaction1 = new TransactionData($this->createTestOptions());
        $transaction1
            ->setTransactionDate(new DateTime('2024-01-15 14:30:25'))
            ->setAmount('150.75')
            ->setCurrency('TRY')
            ->setMerchantOrderId('ORD-001')
            ->setGatewayId('GW-123456')
            ->setFees('3.50')
            ->setTransactionId('TXN-789012')
            ->setTransactionStatus('APPROVED')
            ->setPaymentMethod('CREDIT_CARD')
            ->setRefNumber('REF-456789')
            ->setInstallment('1')
            ->setCardType('VISA')
            ->setMerchantCommission('2.25')
            ->setUserCommission('0.00')
            ->setSettlementDate(new DateTime('2024-01-16 10:00:00'));

        $transactions[] = $transaction1;

        $transaction2 = new TransactionData($this->createTestOptions());
        $transaction2
            ->setTransactionDate(new DateTime('2024-01-16 16:45:12'))
            ->setAmount('89.99')
            ->setCurrency('USD')
            ->setMerchantOrderId('ORD-002')
            ->setGatewayId('GW-123457')
            ->setFees('2.15')
            ->setTransactionId('TXN-789013')
            ->setTransactionStatus('APPROVED')
            ->setPaymentMethod('CREDIT_CARD')
            ->setRefNumber('REF-456790')
            ->setInstallment('3')
            ->setCardType('MASTERCARD')
            ->setMerchantCommission('1.35')
            ->setUserCommission('0.50')
            ->setSettlementDate(new DateTime('2024-01-17 10:00:00'));

        $transactions[] = $transaction2;

        return $transactions;
    }
}