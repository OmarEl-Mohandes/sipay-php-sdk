<?php

declare(strict_types=1);

namespace Sipay\Models;

use DateTime;
use Sipay\Models\TransactionData;
use Sipay\TestCase;

class TransactionDataTest extends TestCase
{
    private TransactionData $transactionData;

    protected function setUp(): void
    {
        parent::setUp();
        $this->transactionData = new TransactionData($this->createTestOptions());
    }

    public function testSetAndGetTransactionDate(): void
    {
        $date = new DateTime('2024-01-15 14:30:25');
        $this->transactionData->setTransactionDate($date);

        $this->assertEquals($date, $this->transactionData->getTransactionDate());
    }

    public function testSetAndGetAmount(): void
    {
        $this->transactionData->setAmount('150.75');
        $this->assertEquals('150.75', $this->transactionData->getAmount());
    }

    public function testSetAndGetCurrency(): void
    {
        $this->transactionData->setCurrency('TRY');
        $this->assertEquals('TRY', $this->transactionData->getCurrency());
    }

    public function testSetAndGetMerchantOrderId(): void
    {
        $this->transactionData->setMerchantOrderId('ORD-001');
        $this->assertEquals('ORD-001', $this->transactionData->getMerchantOrderId());
    }

    public function testSetAndGetGatewayId(): void
    {
        $this->transactionData->setGatewayId('GW-123456');
        $this->assertEquals('GW-123456', $this->transactionData->getGatewayId());
    }

    public function testSetAndGetFees(): void
    {
        $this->transactionData->setFees('3.50');
        $this->assertEquals('3.50', $this->transactionData->getFees());
    }

    public function testSetAndGetTransactionId(): void
    {
        $this->transactionData->setTransactionId('TXN-789012');
        $this->assertEquals('TXN-789012', $this->transactionData->getTransactionId());
    }

    public function testSetAndGetTransactionStatus(): void
    {
        $this->transactionData->setTransactionStatus('APPROVED');
        $this->assertEquals('APPROVED', $this->transactionData->getTransactionStatus());
    }

    public function testSetAndGetPaymentMethod(): void
    {
        $this->transactionData->setPaymentMethod('CREDIT_CARD');
        $this->assertEquals('CREDIT_CARD', $this->transactionData->getPaymentMethod());
    }

    public function testSetAndGetRefNumber(): void
    {
        $this->transactionData->setRefNumber('REF-456789');
        $this->assertEquals('REF-456789', $this->transactionData->getRefNumber());
    }

    public function testSetAndGetInstallment(): void
    {
        $this->transactionData->setInstallment('3');
        $this->assertEquals('3', $this->transactionData->getInstallment());
    }

    public function testSetAndGetCardType(): void
    {
        $this->transactionData->setCardType('VISA');
        $this->assertEquals('VISA', $this->transactionData->getCardType());
    }

    public function testSetAndGetMerchantCommission(): void
    {
        $this->transactionData->setMerchantCommission('2.25');
        $this->assertEquals('2.25', $this->transactionData->getMerchantCommission());
    }

    public function testSetAndGetUserCommission(): void
    {
        $this->transactionData->setUserCommission('0.50');
        $this->assertEquals('0.50', $this->transactionData->getUserCommission());
    }

    public function testSetAndGetSettlementDate(): void
    {
        $date = new DateTime('2024-01-16 10:00:00');
        $this->transactionData->setSettlementDate($date);

        $this->assertEquals($date, $this->transactionData->getSettlementDate());
    }

    public function testToArrayWithAllFields(): void
    {
        $transactionDate = new DateTime('2024-01-15 14:30:25');
        $settlementDate = new DateTime('2024-01-16 10:00:00');

        $this->transactionData
            ->setTransactionDate($transactionDate)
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
            ->setSettlementDate($settlementDate);

        $array = $this->transactionData->toArray();

        $expectedArray = [
            'transaction_date' => '2024-01-15 14:30:25',
            'amount' => '150.75',
            'currency' => 'TRY',
            'merchant_order_id' => 'ORD-001',
            'gateway_id' => 'GW-123456',
            'fees' => '3.50',
            'transaction_id' => 'TXN-789012',
            'transaction_status' => 'APPROVED',
            'payment_method' => 'CREDIT_CARD',
            'ref_number' => 'REF-456789',
            'installment' => '1',
            'card_type' => 'VISA',
            'merchant_commission' => '2.25',
            'user_commission' => '0.00',
            'settlement_date' => '2024-01-16 10:00:00',
        ];

        $this->assertEquals($expectedArray, $array);
    }

    public function testToArrayWithSpecificColumns(): void
    {
        $transactionDate = new DateTime('2024-01-15 14:30:25');

        $this->transactionData
            ->setTransactionDate($transactionDate)
            ->setAmount('150.75')
            ->setCurrency('TRY')
            ->setMerchantOrderId('ORD-001')
            ->setGatewayId('GW-123456');

        $columns = ['transaction_date', 'amount', 'currency'];
        $array = $this->transactionData->toArray($columns);

        $expectedArray = [
            'transaction_date' => '2024-01-15 14:30:25',
            'amount' => '150.75',
            'currency' => 'TRY',
        ];

        $this->assertEquals($expectedArray, $array);
    }

    public function testToArrayWithInvalidColumns(): void
    {
        $this->transactionData
            ->setAmount('150.75')
            ->setCurrency('TRY');

        $columns = ['transaction_date', 'amount', 'invalid_column'];
        $array = $this->transactionData->toArray($columns);

        // Should only include valid columns
        $expectedArray = [
            'transaction_date' => null,
            'amount' => '150.75',
        ];

        $this->assertEquals($expectedArray, $array);
    }

    public function testToArrayWithEmptyColumns(): void
    {
        $this->transactionData
            ->setAmount('150.75')
            ->setCurrency('TRY');

        $array = $this->transactionData->toArray([]);

        // Should return all fields when columns array is empty
        $this->assertArrayHasKey('transaction_date', $array);
        $this->assertArrayHasKey('amount', $array);
        $this->assertArrayHasKey('currency', $array);
        $this->assertArrayHasKey('merchant_order_id', $array);
        $this->assertEquals('150.75', $array['amount']);
        $this->assertEquals('TRY', $array['currency']);
    }

    public function testToArrayWithNullDates(): void
    {
        $this->transactionData
            ->setAmount('150.75')
            ->setCurrency('TRY')
            ->setTransactionDate(null)
            ->setSettlementDate(null);

        $array = $this->transactionData->toArray();

        $this->assertNull($array['transaction_date']);
        $this->assertNull($array['settlement_date']);
    }

    public function testFluentInterface(): void
    {
        $transactionDate = new DateTime('2024-01-15 14:30:25');
        $settlementDate = new DateTime('2024-01-16 10:00:00');

        $result = $this->transactionData
            ->setTransactionDate($transactionDate)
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
            ->setSettlementDate($settlementDate);

        $this->assertInstanceOf(TransactionData::class, $result);
        $this->assertEquals($transactionDate, $this->transactionData->getTransactionDate());
        $this->assertEquals('150.75', $this->transactionData->getAmount());
        $this->assertEquals('TRY', $this->transactionData->getCurrency());
        $this->assertEquals('ORD-001', $this->transactionData->getMerchantOrderId());
        $this->assertEquals($settlementDate, $this->transactionData->getSettlementDate());
    }

    public function testSetNullValues(): void
    {
        $this->transactionData
            ->setTransactionDate(null)
            ->setAmount(null)
            ->setCurrency(null)
            ->setMerchantOrderId(null)
            ->setGatewayId(null)
            ->setFees(null)
            ->setTransactionId(null)
            ->setTransactionStatus(null)
            ->setPaymentMethod(null)
            ->setRefNumber(null)
            ->setInstallment(null)
            ->setCardType(null)
            ->setMerchantCommission(null)
            ->setUserCommission(null)
            ->setSettlementDate(null);

        $this->assertNull($this->transactionData->getTransactionDate());
        $this->assertNull($this->transactionData->getAmount());
        $this->assertNull($this->transactionData->getCurrency());
        $this->assertNull($this->transactionData->getMerchantOrderId());
        $this->assertNull($this->transactionData->getGatewayId());
        $this->assertNull($this->transactionData->getFees());
        $this->assertNull($this->transactionData->getTransactionId());
        $this->assertNull($this->transactionData->getTransactionStatus());
        $this->assertNull($this->transactionData->getPaymentMethod());
        $this->assertNull($this->transactionData->getRefNumber());
        $this->assertNull($this->transactionData->getInstallment());
        $this->assertNull($this->transactionData->getCardType());
        $this->assertNull($this->transactionData->getMerchantCommission());
        $this->assertNull($this->transactionData->getUserCommission());
        $this->assertNull($this->transactionData->getSettlementDate());
    }
}