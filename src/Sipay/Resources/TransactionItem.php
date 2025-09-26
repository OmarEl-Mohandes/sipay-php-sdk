<?php

declare(strict_types=1);

namespace Sipay\Resources;

use Sipay\SipayResource;

class TransactionItem extends SipayResource
{
    private ?string $transactionId = null;
    private ?string $orderId = null;
    private ?string $invoiceId = null;
    private ?string $customerId = null;
    private ?float $amount = null;
    private ?string $currency = null;
    private ?int $status = null;
    private ?string $transactionType = null;
    private ?int $paymentStatus = null;
    private ?string $paymentMethod = null;
    private ?string $cardNumber = null;
    private ?string $cardType = null;
    private ?string $transactionDate = null;
    private ?string $settlementDate = null;
    private ?float $merchantCommission = null;
    private ?float $userCommission = null;
    private ?float $totalRefundedAmount = null;
    private ?int $installment = null;
    private ?string $message = null;
    private ?string $refNumber = null;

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

    public function getInvoiceId(): ?string
    {
        return $this->invoiceId;
    }

    public function setInvoiceId(?string $invoiceId): self
    {
        $this->invoiceId = $invoiceId;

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

    public function getStatus(): ?int
    {
        return $this->status;
    }

    public function setStatus(?int $status): self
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

    public function getPaymentStatus(): ?int
    {
        return $this->paymentStatus;
    }

    public function setPaymentStatus(?int $paymentStatus): self
    {
        $this->paymentStatus = $paymentStatus;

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

    public function getCardNumber(): ?string
    {
        return $this->cardNumber;
    }

    public function setCardNumber(?string $cardNumber): self
    {
        $this->cardNumber = $cardNumber;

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

    public function getTransactionDate(): ?string
    {
        return $this->transactionDate;
    }

    public function setTransactionDate(?string $transactionDate): self
    {
        $this->transactionDate = $transactionDate;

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

    public function getTotalRefundedAmount(): ?float
    {
        return $this->totalRefundedAmount;
    }

    public function setTotalRefundedAmount(?float $totalRefundedAmount): self
    {
        $this->totalRefundedAmount = $totalRefundedAmount;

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

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(?string $message): self
    {
        $this->message = $message;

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
}