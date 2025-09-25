<?php

declare(strict_types=1);

namespace Sipay\Requests;

use Sipay\JsonBuilder;
use Sipay\RequestPayload;
use Sipay\Requests\Concerns\InteractsHashKey;
use Sipay\Requests\Contracts\WithHashKey;
use Sipay\RequestStringBuilder;

class ListTransactionsRequest extends RequestPayload implements WithHashKey
{
    use InteractsHashKey;

    private ?string $startDate = null;
    private ?string $endDate = null;
    private ?string $status = null;
    private ?string $transactionType = null;
    private ?string $customerId = null;
    private ?string $merchantOrderId = null;
    private ?int $limit = null;
    private ?int $offset = null;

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

    public function getCustomerId(): ?string
    {
        return $this->customerId;
    }

    public function setCustomerId(?string $customerId): self
    {
        $this->customerId = $customerId;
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

    public function getLimit(): ?int
    {
        return $this->limit;
    }

    public function setLimit(?int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    public function getOffset(): ?int
    {
        return $this->offset;
    }

    public function setOffset(?int $offset): self
    {
        $this->offset = $offset;
        return $this;
    }

    public function generateHashKeyParts(): array
    {
        $parts = [$this->getMerchantKey()];

        if ($this->startDate) {
            $parts[] = $this->startDate;
        }
        if ($this->endDate) {
            $parts[] = $this->endDate;
        }
        if ($this->status) {
            $parts[] = $this->status;
        }

        return $parts;
    }

    public function getJsonObject()
    {
        $builder = JsonBuilder::create()
            ->add("merchant_key", $this->getMerchantKey())
            ->add("hash_key", $this->getHashKey());

        if ($this->startDate) {
            $builder->add("start_date", $this->startDate);
        }
        if ($this->endDate) {
            $builder->add("end_date", $this->endDate);
        }
        if ($this->status) {
            $builder->add("status", $this->status);
        }
        if ($this->transactionType) {
            $builder->add("transaction_type", $this->transactionType);
        }
        if ($this->customerId) {
            $builder->add("customer_id", $this->customerId);
        }
        if ($this->merchantOrderId) {
            $builder->add("merchant_order_id", $this->merchantOrderId);
        }
        if ($this->limit) {
            $builder->add("limit", $this->limit);
        }
        if ($this->offset) {
            $builder->add("offset", $this->offset);
        }

        return $builder->getObject();
    }

    public function toPKIRequestString()
    {
        $builder = RequestStringBuilder::create()
            ->append("merchant_key", $this->getMerchantKey());

        if ($this->startDate) {
            $builder->append("start_date", $this->startDate);
        }
        if ($this->endDate) {
            $builder->append("end_date", $this->endDate);
        }
        if ($this->status) {
            $builder->append("status", $this->status);
        }
        if ($this->transactionType) {
            $builder->append("transaction_type", $this->transactionType);
        }
        if ($this->customerId) {
            $builder->append("customer_id", $this->customerId);
        }
        if ($this->merchantOrderId) {
            $builder->append("merchant_order_id", $this->merchantOrderId);
        }
        if ($this->limit) {
            $builder->append("limit", $this->limit);
        }
        if ($this->offset) {
            $builder->append("offset", $this->offset);
        }

        return $builder->append("hash_key", $this->getHashKey())
            ->getRequestString();
    }
}