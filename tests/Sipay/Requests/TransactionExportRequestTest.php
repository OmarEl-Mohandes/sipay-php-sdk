<?php

declare(strict_types=1);

namespace Sipay\Requests;

use DateTime;
use Sipay\Exceptions\InvalidArgumentException;
use Sipay\Requests\TransactionExportRequest;
use Sipay\TestCase;

class TransactionExportRequestTest extends TestCase
{
    private TransactionExportRequest $request;

    protected function setUp(): void
    {
        parent::setUp();
        $this->request = new TransactionExportRequest($this->createTestOptions());
    }

    public function testSetAndGetStartDate(): void
    {
        $date = new DateTime('2024-01-01 00:00:00');
        $this->request->setStartDate($date);

        $this->assertEquals($date, $this->request->getStartDate());
    }

    public function testSetAndGetEndDate(): void
    {
        $date = new DateTime('2024-01-31 23:59:59');
        $this->request->setEndDate($date);

        $this->assertEquals($date, $this->request->getEndDate());
    }

    public function testSetAndGetValidColumns(): void
    {
        $columns = ['transaction_date', 'amount', 'currency', 'merchant_order_id'];
        $this->request->setColumns($columns);

        $this->assertEquals($columns, $this->request->getColumns());
    }

    public function testSetColumnsThrowsExceptionForInvalidColumn(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Unsupported column: invalid_column');

        $this->request->setColumns(['transaction_date', 'invalid_column']);
    }

    public function testSetAndGetValidFormat(): void
    {
        $this->request->setFormat('json');
        $this->assertEquals('json', $this->request->getFormat());

        $this->request->setFormat('csv');
        $this->assertEquals('csv', $this->request->getFormat());
    }

    public function testDefaultFormat(): void
    {
        $this->assertEquals('csv', $this->request->getFormat());
    }

    public function testSetFormatThrowsExceptionForInvalidFormat(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Unsupported format: xml. Supported formats are: csv, json');

        $this->request->setFormat('xml');
    }

    public function testSetAndGetValidLimit(): void
    {
        $this->request->setLimit(100);
        $this->assertEquals(100, $this->request->getLimit());
    }

    public function testSetLimitThrowsExceptionForInvalidLimit(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Limit must be greater than 0');

        $this->request->setLimit(0);
    }

    public function testSetAndGetTransactionStatus(): void
    {
        $this->request->setTransactionStatus('APPROVED');
        $this->assertEquals('APPROVED', $this->request->getTransactionStatus());
    }

    public function testSetAndGetCurrency(): void
    {
        $this->request->setCurrency('TRY');
        $this->assertEquals('TRY', $this->request->getCurrency());
    }

    public function testSetAndGetPaymentMethod(): void
    {
        $this->request->setPaymentMethod('CREDIT_CARD');
        $this->assertEquals('CREDIT_CARD', $this->request->getPaymentMethod());
    }

    public function testGetJsonObjectWithAllFields(): void
    {
        $startDate = new DateTime('2024-01-01 00:00:00');
        $endDate = new DateTime('2024-01-31 23:59:59');
        $columns = ['transaction_date', 'amount', 'currency'];

        $this->request
            ->setStartDate($startDate)
            ->setEndDate($endDate)
            ->setColumns($columns)
            ->setFormat('json')
            ->setLimit(100)
            ->setTransactionStatus('APPROVED')
            ->setCurrency('TRY')
            ->setPaymentMethod('CREDIT_CARD');

        $jsonObject = $this->request->getJsonObject();

        $this->assertIsArray($jsonObject);
        $this->assertEquals('2024-01-01 00:00:00', $jsonObject['start_date']);
        $this->assertEquals('2024-01-31 23:59:59', $jsonObject['end_date']);
        $this->assertEquals($columns, $jsonObject['columns']);
        $this->assertEquals('json', $jsonObject['format']);
        $this->assertEquals(100, $jsonObject['limit']);
        $this->assertEquals('APPROVED', $jsonObject['transaction_status']);
        $this->assertEquals('TRY', $jsonObject['currency']);
        $this->assertEquals('CREDIT_CARD', $jsonObject['payment_method']);
    }

    public function testGetJsonObjectWithMinimalFields(): void
    {
        $jsonObject = $this->request->getJsonObject();

        $this->assertIsArray($jsonObject);
        $this->assertEquals('csv', $jsonObject['format']);
        $this->assertArrayNotHasKey('start_date', $jsonObject);
        $this->assertArrayNotHasKey('end_date', $jsonObject);
        $this->assertArrayNotHasKey('columns', $jsonObject);
        $this->assertArrayNotHasKey('limit', $jsonObject);
        $this->assertArrayNotHasKey('transaction_status', $jsonObject);
        $this->assertArrayNotHasKey('currency', $jsonObject);
        $this->assertArrayNotHasKey('payment_method', $jsonObject);
    }

    public function testGetHashedValue(): void
    {
        $startDate = new DateTime('2024-01-01 00:00:00');
        $endDate = new DateTime('2024-01-31 23:59:59');

        $this->request
            ->setStartDate($startDate)
            ->setEndDate($endDate)
            ->setFormat('json');

        $hashedValue = $this->request->getHashedValue();

        $this->assertIsString($hashedValue);
        $this->assertNotEmpty($hashedValue);

        // Verify the hash contains expected components
        $expectedString = 'test_merchant_id2024-01-01 00:00:002024-01-31 23:59:59jsontest_merchant_key';
        $this->assertEquals($expectedString, $hashedValue);
    }

    public function testGetHashedValueWithNullDates(): void
    {
        $this->request->setFormat('csv');

        $hashedValue = $this->request->getHashedValue();

        $expectedString = 'test_merchant_idcsvtest_merchant_key';
        $this->assertEquals($expectedString, $hashedValue);
    }

    public function testSetColumnsWithAllSupportedColumns(): void
    {
        $supportedColumns = [
            'transaction_date',
            'amount',
            'currency',
            'merchant_order_id',
            'gateway_id',
            'fees',
            'transaction_id',
            'transaction_status',
            'payment_method',
            'ref_number',
            'installment',
            'card_type',
            'merchant_commission',
            'user_commission',
            'settlement_date',
        ];

        $this->request->setColumns($supportedColumns);
        $this->assertEquals($supportedColumns, $this->request->getColumns());
    }

    public function testSetColumnsWithEmptyArray(): void
    {
        $this->request->setColumns([]);
        $this->assertEquals([], $this->request->getColumns());
    }

    public function testFluentInterface(): void
    {
        $startDate = new DateTime('2024-01-01');
        $endDate = new DateTime('2024-01-31');
        $columns = ['transaction_date', 'amount'];

        $result = $this->request
            ->setStartDate($startDate)
            ->setEndDate($endDate)
            ->setColumns($columns)
            ->setFormat('json')
            ->setLimit(50)
            ->setTransactionStatus('APPROVED')
            ->setCurrency('TRY')
            ->setPaymentMethod('CREDIT_CARD');

        $this->assertInstanceOf(TransactionExportRequest::class, $result);
        $this->assertEquals($startDate, $this->request->getStartDate());
        $this->assertEquals($endDate, $this->request->getEndDate());
        $this->assertEquals($columns, $this->request->getColumns());
        $this->assertEquals('json', $this->request->getFormat());
        $this->assertEquals(50, $this->request->getLimit());
        $this->assertEquals('APPROVED', $this->request->getTransactionStatus());
        $this->assertEquals('TRY', $this->request->getCurrency());
        $this->assertEquals('CREDIT_CARD', $this->request->getPaymentMethod());
    }

    public function testSetNullValues(): void
    {
        $this->request
            ->setStartDate(null)
            ->setEndDate(null)
            ->setLimit(null)
            ->setTransactionStatus(null)
            ->setCurrency(null)
            ->setPaymentMethod(null);

        $this->assertNull($this->request->getStartDate());
        $this->assertNull($this->request->getEndDate());
        $this->assertNull($this->request->getLimit());
        $this->assertNull($this->request->getTransactionStatus());
        $this->assertNull($this->request->getCurrency());
        $this->assertNull($this->request->getPaymentMethod());
    }
}