<?php

declare(strict_types=1);

namespace Sipay\Resources;

use Sipay\SipayResource;

class Transaction extends SipayResource
{
    private ?string $transactionId = null;
    private ?string $orderId = null;
    private ?string $merchantOrderId = null;
    private ?string $gatewayId = null;
    private ?string $customerId = null;
    private ?string $transactionDate = null;
    private ?float $amount = null;
    private ?string $currency = null;
    private ?string $status = null;
    private ?string $transactionType = null;
    private ?string $paymentMethod = null;
    private ?string $ccNo = null;
    private ?float $merchantCommission = null;
    private ?float $userCommission = null;
    private ?float $totalFees = null;
    private ?string $settlementDate = null;
    private ?int $installment = null;
    private ?string $cardType = null;
    private ?string $refNumber = null;
    private ?float $refundedAmount = null;

    public function getTransactionId(): ?string
    {
        return $this->transactionId;
    }

    public function setTransactionId(?string $transactionId): self
    {
        $this->transactionId = $transactionId;
        return $this;
    }

    public function getOrderId(): ?string
    {
        return $this->orderId;
    }

    public function setOrderId(?string $orderId): self
    {
        $this->orderId = $orderId;
        return $this;
    }

    public function getMerchantOrderId(): ?string
    {
        return $this->merchantOrderId;
    }

    public function setMerchantOrderId(?string $merchantOrderId): self
    {
        $this->merchantOrderId = $merchantOrderId;
        return $this;
    }

    public function getGatewayId(): ?string
    {
        return $this->gatewayId;
    }

    public function setGatewayId(?string $gatewayId): self
    {
        $this->gatewayId = $gatewayId;
        return $this;
    }

    public function getCustomerId(): ?string
    {
        return $this->customerId;
    }

    public function setCustomerId(?string $customerId): self
    {
        $this->customerId = $customerId;
        return $this;
    }

    public function getTransactionDate(): ?string
    {
        return $this->transactionDate;
    }

    public function setTransactionDate(?string $transactionDate): self
    {
        $this->transactionDate = $transactionDate;
        return $this;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(?float $amount): self
    {
        $this->amount = $amount;
        return $this;
    }

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function setCurrency(?string $currency): self
    {
        $this->currency = $currency;
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getTransactionType(): ?string
    {
        return $this->transactionType;
    }

    public function setTransactionType(?string $transactionType): self
    {
        $this->transactionType = $transactionType;
        return $this;
    }

    public function getPaymentMethod(): ?string
    {
        return $this->paymentMethod;
    }

    public function setPaymentMethod(?string $paymentMethod): self
    {
        $this->paymentMethod = $paymentMethod;
        return $this;
    }

    public function getCcNo(): ?string
    {
        return $this->ccNo;
    }

    public function setCcNo(?string $ccNo): self
    {
        $this->ccNo = $ccNo;
        return $this;
    }

    public function getMerchantCommission(): ?float
    {
        return $this->merchantCommission;
    }

    public function setMerchantCommission(?float $merchantCommission): self
    {
        $this->merchantCommission = $merchantCommission;
        return $this;
    }

    public function getUserCommission(): ?float
    {
        return $this->userCommission;
    }

    public function setUserCommission(?float $userCommission): self
    {
        $this->userCommission = $userCommission;
        return $this;
    }

    public function getTotalFees(): ?float
    {
        return $this->totalFees;
    }

    public function setTotalFees(?float $totalFees): self
    {
        $this->totalFees = $totalFees;
        return $this;
    }

    public function getSettlementDate(): ?string
    {
        return $this->settlementDate;
    }

    public function setSettlementDate(?string $settlementDate): self
    {
        $this->settlementDate = $settlementDate;
        return $this;
    }

    public function getInstallment(): ?int
    {
        return $this->installment;
    }

    public function setInstallment(?int $installment): self
    {
        $this->installment = $installment;
        return $this;
    }

    public function getCardType(): ?string
    {
        return $this->cardType;
    }

    public function setCardType(?string $cardType): self
    {
        $this->cardType = $cardType;
        return $this;
    }

    public function getRefNumber(): ?string
    {
        return $this->refNumber;
    }

    public function setRefNumber(?string $refNumber): self
    {
        $this->refNumber = $refNumber;
        return $this;
    }

    public function getRefundedAmount(): ?float
    {
        return $this->refundedAmount;
    }

    public function setRefundedAmount(?float $refundedAmount): self
    {
        $this->refundedAmount = $refundedAmount;
        return $this;
    }

    /**
     * Convert transaction data to array for export purposes
     */
    public function toArray(): array
    {
        return [
            'transaction_id' => $this->transactionId,
            'order_id' => $this->orderId,
            'merchant_order_id' => $this->merchantOrderId,
            'gateway_id' => $this->gatewayId,
            'customer_id' => $this->customerId,
            'transaction_date' => $this->transactionDate,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'status' => $this->status,
            'transaction_type' => $this->transactionType,
            'payment_method' => $this->paymentMethod,
            'cc_no' => $this->ccNo,
            'merchant_commission' => $this->merchantCommission,
            'user_commission' => $this->userCommission,
            'total_fees' => $this->totalFees,
            'settlement_date' => $this->settlementDate,
            'installment' => $this->installment,
            'card_type' => $this->cardType,
            'ref_number' => $this->refNumber,
            'refunded_amount' => $this->refundedAmount,
        ];
    }
}