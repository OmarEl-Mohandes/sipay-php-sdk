<?php

declare(strict_types=1);

namespace Sipay\Requests;

use DateTime;
use Sipay\Exceptions\InvalidArgumentException;
use Sipay\RequestPayload;
use Sipay\Requests\Concerns\InteractsHashKey;
use Sipay\Requests\Contracts\WithHashKey;

class TransactionExportRequest extends RequestPayload implements WithHashKey
{
    use InteractsHashKey;

    /**
     * Start date for transaction export range.
     */
    private ?DateTime $startDate = null;

    /**
     * End date for transaction export range.
     */
    private ?DateTime $endDate = null;

    /**
     * Array of column names to include in export.
     * Supported columns: transaction_date, amount, currency, merchant_order_id,
     * gateway_id, fees, transaction_id, transaction_status, payment_method,
     * ref_number, installment, card_type, merchant_commission, user_commission, settlement_date
     */
    private array $columns = [];

    /**
     * Export format: 'csv' or 'json'.
     */
    private string $format = 'csv';

    /**
     * Maximum number of records to export.
     */
    private ?int $limit = null;

    /**
     * Transaction status filter.
     */
    private ?string $transactionStatus = null;

    /**
     * Currency filter.
     */
    private ?string $currency = null;

    /**
     * Payment method filter.
     */
    private ?string $paymentMethod = null;

    public function getStartDate(): ?DateTime
    {
        return $this->startDate;
    }

    public function setStartDate(?DateTime $startDate): self
    {
        $this->startDate = $startDate;

        return $this;
    }

    public function getEndDate(): ?DateTime
    {
        return $this->endDate;
    }

    public function setEndDate(?DateTime $endDate): self
    {
        $this->endDate = $endDate;

        return $this;
    }

    public function getColumns(): array
    {
        return $this->columns;
    }

    public function setColumns(array $columns): self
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

        foreach ($columns as $column) {
            if (!in_array($column, $supportedColumns, true)) {
                throw new InvalidArgumentException("Unsupported column: {$column}");
            }
        }

        $this->columns = $columns;

        return $this;
    }

    public function getFormat(): string
    {
        return $this->format;
    }

    public function setFormat(string $format): self
    {
        if (!in_array($format, ['csv', 'json'], true)) {
            throw new InvalidArgumentException("Unsupported format: {$format}. Supported formats are: csv, json");
        }

        $this->format = $format;

        return $this;
    }

    public function getLimit(): ?int
    {
        return $this->limit;
    }

    public function setLimit(?int $limit): self
    {
        if ($limit !== null && $limit < 1) {
            throw new InvalidArgumentException("Limit must be greater than 0");
        }

        $this->limit = $limit;

        return $this;
    }

    public function getTransactionStatus(): ?string
    {
        return $this->transactionStatus;
    }

    public function setTransactionStatus(?string $transactionStatus): self
    {
        $this->transactionStatus = $transactionStatus;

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

    public function getPaymentMethod(): ?string
    {
        return $this->paymentMethod;
    }

    public function setPaymentMethod(?string $paymentMethod): self
    {
        $this->paymentMethod = $paymentMethod;

        return $this;
    }

    public function getJsonObject(): array
    {
        $data = [];

        if ($this->startDate !== null) {
            $data['start_date'] = $this->startDate->format('Y-m-d H:i:s');
        }

        if ($this->endDate !== null) {
            $data['end_date'] = $this->endDate->format('Y-m-d H:i:s');
        }

        if (!empty($this->columns)) {
            $data['columns'] = $this->columns;
        }

        $data['format'] = $this->format;

        if ($this->limit !== null) {
            $data['limit'] = $this->limit;
        }

        if ($this->transactionStatus !== null) {
            $data['transaction_status'] = $this->transactionStatus;
        }

        if ($this->currency !== null) {
            $data['currency'] = $this->currency;
        }

        if ($this->paymentMethod !== null) {
            $data['payment_method'] = $this->paymentMethod;
        }

        return $data;
    }

    public function getHashedValue(): string
    {
        $hashData = [
            'merchant_id' => $this->getOptions()->getMerchantId(),
            'start_date' => $this->startDate?->format('Y-m-d H:i:s'),
            'end_date' => $this->endDate?->format('Y-m-d H:i:s'),
            'format' => $this->format,
            'merchant_key' => $this->getOptions()->getMerchantKey(),
        ];

        return implode('', array_filter($hashData));
    }
}