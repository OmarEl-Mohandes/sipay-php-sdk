<?php

declare(strict_types=1);

namespace Sipay\Resources;

use Sipay\TestCase;

class TransactionTest extends TestCase
{
    public function testTransactionGettersAndSetters(): void
    {
        $transaction = new Transaction();

        $transaction->setTransactionId('txn_123')
            ->setOrderId('order_456')
            ->setMerchantOrderId('merchant_order_789')
            ->setGatewayId('gateway_abc')
            ->setCustomerId('customer_def')
            ->setTransactionDate('2024-01-15 10:30:00')
            ->setAmount(100.50)
            ->setCurrency('USD')
            ->setStatus('successful')
            ->setTransactionType('Auth')
            ->setPaymentMethod('credit_card')
            ->setCcNo('****1234')
            ->setMerchantCommission(2.50)
            ->setUserCommission(1.50)
            ->setTotalFees(4.00)
            ->setSettlementDate('2024-01-16')
            ->setInstallment(3)
            ->setCardType('VISA')
            ->setRefNumber('REF123456')
            ->setRefundedAmount(0.00);

        $this->assertEquals('txn_123', $transaction->getTransactionId());
        $this->assertEquals('order_456', $transaction->getOrderId());
        $this->assertEquals('merchant_order_789', $transaction->getMerchantOrderId());
        $this->assertEquals('gateway_abc', $transaction->getGatewayId());
        $this->assertEquals('customer_def', $transaction->getCustomerId());
        $this->assertEquals('2024-01-15 10:30:00', $transaction->getTransactionDate());
        $this->assertEquals(100.50, $transaction->getAmount());
        $this->assertEquals('USD', $transaction->getCurrency());
        $this->assertEquals('successful', $transaction->getStatus());
        $this->assertEquals('Auth', $transaction->getTransactionType());
        $this->assertEquals('credit_card', $transaction->getPaymentMethod());
        $this->assertEquals('****1234', $transaction->getCcNo());
        $this->assertEquals(2.50, $transaction->getMerchantCommission());
        $this->assertEquals(1.50, $transaction->getUserCommission());
        $this->assertEquals(4.00, $transaction->getTotalFees());
        $this->assertEquals('2024-01-16', $transaction->getSettlementDate());
        $this->assertEquals(3, $transaction->getInstallment());
        $this->assertEquals('VISA', $transaction->getCardType());
        $this->assertEquals('REF123456', $transaction->getRefNumber());
        $this->assertEquals(0.00, $transaction->getRefundedAmount());
    }

    public function testToArray(): void
    {
        $transaction = new Transaction();

        $transaction->setTransactionId('txn_123')
            ->setOrderId('order_456')
            ->setMerchantOrderId('merchant_order_789')
            ->setAmount(100.50)
            ->setCurrency('USD')
            ->setStatus('successful')
            ->setTransactionType('Auth')
            ->setTotalFees(4.00);

        $array = $transaction->toArray();

        $expectedArray = [
            'transaction_id' => 'txn_123',
            'order_id' => 'order_456',
            'merchant_order_id' => 'merchant_order_789',
            'gateway_id' => null,
            'customer_id' => null,
            'transaction_date' => null,
            'amount' => 100.50,
            'currency' => 'USD',
            'status' => 'successful',
            'transaction_type' => 'Auth',
            'payment_method' => null,
            'cc_no' => null,
            'merchant_commission' => null,
            'user_commission' => null,
            'total_fees' => 4.00,
            'settlement_date' => null,
            'installment' => null,
            'card_type' => null,
            'ref_number' => null,
            'refunded_amount' => null,
        ];

        $this->assertEquals($expectedArray, $array);
    }

    public function testDefaultValues(): void
    {
        $transaction = new Transaction();

        $this->assertNull($transaction->getTransactionId());
        $this->assertNull($transaction->getOrderId());
        $this->assertNull($transaction->getMerchantOrderId());
        $this->assertNull($transaction->getGatewayId());
        $this->assertNull($transaction->getCustomerId());
        $this->assertNull($transaction->getTransactionDate());
        $this->assertNull($transaction->getAmount());
        $this->assertNull($transaction->getCurrency());
        $this->assertNull($transaction->getStatus());
        $this->assertNull($transaction->getTransactionType());
        $this->assertNull($transaction->getPaymentMethod());
        $this->assertNull($transaction->getCcNo());
        $this->assertNull($transaction->getMerchantCommission());
        $this->assertNull($transaction->getUserCommission());
        $this->assertNull($transaction->getTotalFees());
        $this->assertNull($transaction->getSettlementDate());
        $this->assertNull($transaction->getInstallment());
        $this->assertNull($transaction->getCardType());
        $this->assertNull($transaction->getRefNumber());
        $this->assertNull($transaction->getRefundedAmount());
    }

    public function testFluentInterface(): void
    {
        $transaction = new Transaction();

        $result = $transaction->setTransactionId('test')
            ->setAmount(100.0)
            ->setStatus('successful');

        $this->assertSame($transaction, $result);
    }
}