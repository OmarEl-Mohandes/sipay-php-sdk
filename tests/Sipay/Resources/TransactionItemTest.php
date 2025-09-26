<?php

declare(strict_types=1);

namespace Sipay\Resources;

use Sipay\TestCase;

class TransactionItemTest extends TestCase
{
    private TransactionItem $transactionItem;

    public function setUp(): void
    {
        parent::setUp();
        $this->transactionItem = new TransactionItem($this->createTestOptions());
    }

    public function testCanSetAndGetAllProperties(): void
    {
        $transactionId = 'txn_123';
        $orderId = 'order_123';
        $invoiceId = 'inv_123';
        $customerId = 'cust_123';
        $amount = 100.50;
        $currency = 'TRY';
        $status = 1;
        $transactionType = 'payment';
        $paymentStatus = 1;
        $paymentMethod = 'credit_card';
        $cardNumber = '****1234';
        $cardType = 'Visa';
        $transactionDate = '2024-01-15 10:30:00';
        $settlementDate = '2024-01-16';
        $merchantCommission = 5.25;
        $userCommission = 2.10;
        $totalRefundedAmount = 0.0;
        $installment = 3;
        $message = 'Success';
        $refNumber = 'REF123456';

        $result = $this->transactionItem
            ->setTransactionId($transactionId)
            ->setOrderId($orderId)
            ->setInvoiceId($invoiceId)
            ->setCustomerId($customerId)
            ->setAmount($amount)
            ->setCurrency($currency)
            ->setStatus($status)
            ->setTransactionType($transactionType)
            ->setPaymentStatus($paymentStatus)
            ->setPaymentMethod($paymentMethod)
            ->setCardNumber($cardNumber)
            ->setCardType($cardType)
            ->setTransactionDate($transactionDate)
            ->setSettlementDate($settlementDate)
            ->setMerchantCommission($merchantCommission)
            ->setUserCommission($userCommission)
            ->setTotalRefundedAmount($totalRefundedAmount)
            ->setInstallment($installment)
            ->setMessage($message)
            ->setRefNumber($refNumber);

        $this->assertSame($this->transactionItem, $result);
        $this->assertEquals($transactionId, $this->transactionItem->getTransactionId());
        $this->assertEquals($orderId, $this->transactionItem->getOrderId());
        $this->assertEquals($invoiceId, $this->transactionItem->getInvoiceId());
        $this->assertEquals($customerId, $this->transactionItem->getCustomerId());
        $this->assertEquals($amount, $this->transactionItem->getAmount());
        $this->assertEquals($currency, $this->transactionItem->getCurrency());
        $this->assertEquals($status, $this->transactionItem->getStatus());
        $this->assertEquals($transactionType, $this->transactionItem->getTransactionType());
        $this->assertEquals($paymentStatus, $this->transactionItem->getPaymentStatus());
        $this->assertEquals($paymentMethod, $this->transactionItem->getPaymentMethod());
        $this->assertEquals($cardNumber, $this->transactionItem->getCardNumber());
        $this->assertEquals($cardType, $this->transactionItem->getCardType());
        $this->assertEquals($transactionDate, $this->transactionItem->getTransactionDate());
        $this->assertEquals($settlementDate, $this->transactionItem->getSettlementDate());
        $this->assertEquals($merchantCommission, $this->transactionItem->getMerchantCommission());
        $this->assertEquals($userCommission, $this->transactionItem->getUserCommission());
        $this->assertEquals($totalRefundedAmount, $this->transactionItem->getTotalRefundedAmount());
        $this->assertEquals($installment, $this->transactionItem->getInstallment());
        $this->assertEquals($message, $this->transactionItem->getMessage());
        $this->assertEquals($refNumber, $this->transactionItem->getRefNumber());
    }

    public function testAllGettersReturnNullByDefault(): void
    {
        $transactionItem = new TransactionItem($this->createTestOptions());

        $this->assertNull($transactionItem->getTransactionId());
        $this->assertNull($transactionItem->getOrderId());
        $this->assertNull($transactionItem->getInvoiceId());
        $this->assertNull($transactionItem->getCustomerId());
        $this->assertNull($transactionItem->getAmount());
        $this->assertNull($transactionItem->getCurrency());
        $this->assertNull($transactionItem->getStatus());
        $this->assertNull($transactionItem->getTransactionType());
        $this->assertNull($transactionItem->getPaymentStatus());
        $this->assertNull($transactionItem->getPaymentMethod());
        $this->assertNull($transactionItem->getCardNumber());
        $this->assertNull($transactionItem->getCardType());
        $this->assertNull($transactionItem->getTransactionDate());
        $this->assertNull($transactionItem->getSettlementDate());
        $this->assertNull($transactionItem->getMerchantCommission());
        $this->assertNull($transactionItem->getUserCommission());
        $this->assertNull($transactionItem->getTotalRefundedAmount());
        $this->assertNull($transactionItem->getInstallment());
        $this->assertNull($transactionItem->getMessage());
        $this->assertNull($transactionItem->getRefNumber());
    }

    public function testSettersWithNullValues(): void
    {
        $this->transactionItem
            ->setTransactionId('test')
            ->setOrderId('test')
            ->setInvoiceId('test')
            ->setCustomerId('test')
            ->setAmount(100.0)
            ->setCurrency('TRY')
            ->setStatus(1)
            ->setTransactionType('payment')
            ->setPaymentStatus(1);

        // Set all to null
        $this->transactionItem
            ->setTransactionId(null)
            ->setOrderId(null)
            ->setInvoiceId(null)
            ->setCustomerId(null)
            ->setAmount(null)
            ->setCurrency(null)
            ->setStatus(null)
            ->setTransactionType(null)
            ->setPaymentStatus(null);

        $this->assertNull($this->transactionItem->getTransactionId());
        $this->assertNull($this->transactionItem->getOrderId());
        $this->assertNull($this->transactionItem->getInvoiceId());
        $this->assertNull($this->transactionItem->getCustomerId());
        $this->assertNull($this->transactionItem->getAmount());
        $this->assertNull($this->transactionItem->getCurrency());
        $this->assertNull($this->transactionItem->getStatus());
        $this->assertNull($this->transactionItem->getTransactionType());
        $this->assertNull($this->transactionItem->getPaymentStatus());
    }
}