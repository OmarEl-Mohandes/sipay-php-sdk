<?php

declare(strict_types=1);

namespace Sipay\Resources\Mapper;

use Sipay\Resources\Transaction;
use Sipay\TestCase;

class TransactionMapperTest extends TestCase
{
    public function testMapJsonBodyWithAllFields(): void
    {
        $jsonData = [
            'status_code' => 100,
            'status_description' => 'Successful',
            'transaction_id' => 'txn_123456',
            'order_id' => 'order_789',
            'merchant_order_id' => 'merchant_order_abc',
            'gateway_id' => 'gateway_def',
            'customer_id' => 'customer_ghi',
            'transaction_date' => '2024-01-15 10:30:00',
            'amount' => '100.50',
            'currency' => 'USD',
            'status' => 'successful',
            'transaction_type' => 'Auth',
            'payment_method' => 'credit_card',
            'cc_no' => '****1234',
            'merchant_commission' => '2.50',
            'user_commission' => '1.50',
            'total_fees' => '4.00',
            'settlement_date' => '2024-01-16',
            'installment' => '3',
            'card_type' => 'VISA',
            'ref_number' => 'REF123456',
            'refunded_amount' => '0.00'
        ];

        $transaction = new Transaction();
        $mapper = new TransactionMapper(json_encode($jsonData), $transaction);

        $result = $mapper->mapJsonBody();

        $this->assertInstanceOf(Transaction::class, $result);
        $this->assertEquals('txn_123456', $result->getTransactionId());
        $this->assertEquals('order_789', $result->getOrderId());
        $this->assertEquals('merchant_order_abc', $result->getMerchantOrderId());
        $this->assertEquals('gateway_def', $result->getGatewayId());
        $this->assertEquals('customer_ghi', $result->getCustomerId());
        $this->assertEquals('2024-01-15 10:30:00', $result->getTransactionDate());
        $this->assertEquals(100.50, $result->getAmount());
        $this->assertEquals('USD', $result->getCurrency());
        $this->assertEquals('successful', $result->getStatus());
        $this->assertEquals('Auth', $result->getTransactionType());
        $this->assertEquals('credit_card', $result->getPaymentMethod());
        $this->assertEquals('****1234', $result->getCcNo());
        $this->assertEquals(2.50, $result->getMerchantCommission());
        $this->assertEquals(1.50, $result->getUserCommission());
        $this->assertEquals(4.00, $result->getTotalFees());
        $this->assertEquals('2024-01-16', $result->getSettlementDate());
        $this->assertEquals(3, $result->getInstallment());
        $this->assertEquals('VISA', $result->getCardType());
        $this->assertEquals('REF123456', $result->getRefNumber());
        $this->assertEquals(0.00, $result->getRefundedAmount());
    }

    public function testMapJsonBodyWithPartialFields(): void
    {
        $jsonData = [
            'status_code' => 100,
            'transaction_id' => 'txn_partial',
            'amount' => '75.25',
            'currency' => 'EUR',
            'status' => 'pending'
        ];

        $transaction = new Transaction();
        $mapper = new TransactionMapper(json_encode($jsonData), $transaction);

        $result = $mapper->mapJsonBody();

        $this->assertEquals('txn_partial', $result->getTransactionId());
        $this->assertEquals(75.25, $result->getAmount());
        $this->assertEquals('EUR', $result->getCurrency());
        $this->assertEquals('pending', $result->getStatus());

        // Fields not in JSON should remain null
        $this->assertNull($result->getOrderId());
        $this->assertNull($result->getMerchantOrderId());
        $this->assertNull($result->getCustomerId());
        $this->assertNull($result->getTransactionType());
    }

    public function testMapJsonBodyWithEmptyData(): void
    {
        $jsonData = [
            'status_code' => 100,
            'status_description' => 'No transactions found'
        ];

        $transaction = new Transaction();
        $mapper = new TransactionMapper(json_encode($jsonData), $transaction);

        $result = $mapper->mapJsonBody();

        $this->assertInstanceOf(Transaction::class, $result);
        $this->assertNull($result->getTransactionId());
        $this->assertNull($result->getAmount());
        $this->assertNull($result->getCurrency());
        $this->assertNull($result->getStatus());
    }

    public function testMapJsonBodyWithNumericConversions(): void
    {
        $jsonData = [
            'status_code' => 100,
            'amount' => '123.456',
            'merchant_commission' => '10.99',
            'user_commission' => '5.01',
            'total_fees' => '15.99',
            'installment' => '12',
            'refunded_amount' => '50.00'
        ];

        $transaction = new Transaction();
        $mapper = new TransactionMapper(json_encode($jsonData), $transaction);

        $result = $mapper->mapJsonBody();

        $this->assertIsFloat($result->getAmount());
        $this->assertEquals(123.456, $result->getAmount());

        $this->assertIsFloat($result->getMerchantCommission());
        $this->assertEquals(10.99, $result->getMerchantCommission());

        $this->assertIsFloat($result->getUserCommission());
        $this->assertEquals(5.01, $result->getUserCommission());

        $this->assertIsFloat($result->getTotalFees());
        $this->assertEquals(15.99, $result->getTotalFees());

        $this->assertIsInt($result->getInstallment());
        $this->assertEquals(12, $result->getInstallment());

        $this->assertIsFloat($result->getRefundedAmount());
        $this->assertEquals(50.00, $result->getRefundedAmount());
    }
}