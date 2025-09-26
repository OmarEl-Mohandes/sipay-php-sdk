<?php

declare(strict_types=1);

namespace Sipay\Requests;

use Sipay\JsonBuilder;
use Sipay\RequestPayload;
use Sipay\Requests\Concerns\InteractsHashKey;
use Sipay\Requests\Contracts\WithHashKey;
use Sipay\RequestStringBuilder;

class RetrieveTransactionListRequest extends RequestPayload implements WithHashKey
{
    use InteractsHashKey;

    private ?string $customerId = null;
    private ?string $startDate = null;
    private ?string $endDate = null;
    private ?int $status = null;
    private ?string $transactionType = null;
    private ?int $paymentStatus = null;
    private ?int $page = null;
    private ?int $limit = null;
    private ?string $orderId = null;
    private ?string $invoiceId = null;
    private ?float $minAmount = null;
    private ?float $maxAmount = null;
    private ?string $currency = null;

    public function getCustomerId(): ?string
    {
        return $this->customerId;
    }

    public function setCustomerId(?string $customerId): self
    {
        $this->customerId = $customerId;

        return $this;
    }

    public function getStartDate(): ?string
    {
        return $this->startDate;
    }

    public function setStartDate(?string $startDate): self
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?string
    {
        return $this->endDate;
    }

    public function setEndDate(?string $endDate): self
    {
        $this->endDate = $endDate;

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

    public function getPage(): ?int
    {
        return $this->page;
    }

    public function setPage(?int $page): self
    {
        $this->page = $page;

        return $this;
    }

    public function getLimit(): ?int
    {
        return $this->limit;
    }

    public function setLimit(?int $limit): self
    {
        $this->limit = $limit;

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

    public function getMinAmount(): ?float
    {
        return $this->minAmount;
    }

    public function setMinAmount(?float $minAmount): self
    {
        $this->minAmount = $minAmount;

        return $this;
    }

    public function getMaxAmount(): ?float
    {
        return $this->maxAmount;
    }

    public function setMaxAmount(?float $maxAmount): self
    {
        $this->maxAmount = $maxAmount;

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

    public function generateHashKeyParts(): array
    {
        return [
            $this->getMerchantKey(),
            $this->getCustomerId() ?? '',
            $this->getStartDate() ?? '',
            $this->getEndDate() ?? '',
        ];
    }

    public function getJsonObject()
    {
        $builder = JsonBuilder::create()
            ->add("merchant_key", $this->getMerchantKey())
            ->add("hash_key", $this->getHashKey());

        // Only add non-null values to the request
        if ($this->getCustomerId() !== null) {
            $builder->add("customer_id", $this->getCustomerId());
        }

        if ($this->getStartDate() !== null) {
            $builder->add("start_date", $this->getStartDate());
        }

        if ($this->getEndDate() !== null) {
            $builder->add("end_date", $this->getEndDate());
        }

        if ($this->getStatus() !== null) {
            $builder->add("status", $this->getStatus());
        }

        if ($this->getTransactionType() !== null) {
            $builder->add("transaction_type", $this->getTransactionType());
        }

        if ($this->getPaymentStatus() !== null) {
            $builder->add("payment_status", $this->getPaymentStatus());
        }

        if ($this->getPage() !== null) {
            $builder->add("page", $this->getPage());
        }

        if ($this->getLimit() !== null) {
            $builder->add("limit", $this->getLimit());
        }

        if ($this->getOrderId() !== null) {
            $builder->add("order_id", $this->getOrderId());
        }

        if ($this->getInvoiceId() !== null) {
            $builder->add("invoice_id", $this->getInvoiceId());
        }

        if ($this->getMinAmount() !== null) {
            $builder->add("min_amount", $this->getMinAmount());
        }

        if ($this->getMaxAmount() !== null) {
            $builder->add("max_amount", $this->getMaxAmount());
        }

        if ($this->getCurrency() !== null) {
            $builder->add("currency", $this->getCurrency());
        }

        return $builder->getObject();
    }

    public function toPKIRequestString()
    {
        $builder = RequestStringBuilder::create()
            ->append("merchant_key", $this->getMerchantKey())
            ->append("hash_key", $this->getHashKey());

        // Only add non-null values to the request string
        if ($this->getCustomerId() !== null) {
            $builder->append("customer_id", $this->getCustomerId());
        }

        if ($this->getStartDate() !== null) {
            $builder->append("start_date", $this->getStartDate());
        }

        if ($this->getEndDate() !== null) {
            $builder->append("end_date", $this->getEndDate());
        }

        if ($this->getStatus() !== null) {
            $builder->append("status", $this->getStatus());
        }

        if ($this->getTransactionType() !== null) {
            $builder->append("transaction_type", $this->getTransactionType());
        }

        if ($this->getPaymentStatus() !== null) {
            $builder->append("payment_status", $this->getPaymentStatus());
        }

        if ($this->getPage() !== null) {
            $builder->append("page", $this->getPage());
        }

        if ($this->getLimit() !== null) {
            $builder->append("limit", $this->getLimit());
        }

        if ($this->getOrderId() !== null) {
            $builder->append("order_id", $this->getOrderId());
        }

        if ($this->getInvoiceId() !== null) {
            $builder->append("invoice_id", $this->getInvoiceId());
        }

        if ($this->getMinAmount() !== null) {
            $builder->append("min_amount", $this->getMinAmount());
        }

        if ($this->getMaxAmount() !== null) {
            $builder->append("max_amount", $this->getMaxAmount());
        }

        if ($this->getCurrency() !== null) {
            $builder->append("currency", $this->getCurrency());
        }

        return $builder->getRequestString();
    }
}