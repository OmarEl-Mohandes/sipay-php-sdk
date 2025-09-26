<?php

declare(strict_types=1);

namespace Sipay\Models;

use DateTime;
use Sipay\Model;

class TransactionData extends Model
{
    private ?DateTime $transactionDate = null;

    private ?string $amount = null;

    private ?string $currency = null;

    private ?string $merchantOrderId = null;

    private ?string $gatewayId = null;

    private ?string $fees = null;

    private ?string $transactionId = null;

    private ?string $transactionStatus = null;

    private ?string $paymentMethod = null;

    private ?string $refNumber = null;

    private ?string $installment = null;

    private ?string $cardType = null;

    private ?string $merchantCommission = null;

    private ?string $userCommission = null;

    private ?DateTime $settlementDate = null;

    public function getTransactionDate(): ?DateTime
    {
        return $this->transactionDate;
    }

    public function setTransactionDate(?DateTime $transactionDate): self
    {
        $this->transactionDate = $transactionDate;

        return $this;
    }

    public function getAmount(): ?string
    {
        return $this->amount;
    }

    public function setAmount(?string $amount): self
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

    public function getFees(): ?string
    {
        return $this->fees;
    }

    public function setFees(?string $fees): self
    {
        $this->fees = $fees;

        return $this;
    }

    public function getTransactionId(): ?string
    {
        return $this->transactionId;
    }

    public function setTransactionId(?string $transactionId): self
    {
        $this->transactionId = $transactionId;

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

    public function getPaymentMethod(): ?string
    {
        return $this->paymentMethod;
    }

    public function setPaymentMethod(?string $paymentMethod): self
    {
        $this->paymentMethod = $paymentMethod;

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

    public function getInstallment(): ?string
    {
        return $this->installment;
    }

    public function setInstallment(?string $installment): self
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

    public function getMerchantCommission(): ?string
    {
        return $this->merchantCommission;
    }

    public function setMerchantCommission(?string $merchantCommission): self
    {
        $this->merchantCommission = $merchantCommission;

        return $this;
    }

    public function getUserCommission(): ?string
    {
        return $this->userCommission;
    }

    public function setUserCommission(?string $userCommission): self
    {
        $this->userCommission = $userCommission;

        return $this;
    }

    public function getSettlementDate(): ?DateTime
    {
        return $this->settlementDate;
    }

    public function setSettlementDate(?DateTime $settlementDate): self
    {
        $this->settlementDate = $settlementDate;

        return $this;
    }

    /**
     * Convert transaction data to array based on specified columns.
     *
     * @param array $columns Array of column names to include
     * @return array
     */
    public function toArray(array $columns = []): array
    {
        $allFields = [
            'transaction_date' => $this->transactionDate?->format('Y-m-d H:i:s'),
            'amount' => $this->amount,
            'currency' => $this->currency,
            'merchant_order_id' => $this->merchantOrderId,
            'gateway_id' => $this->gatewayId,
            'fees' => $this->fees,
            'transaction_id' => $this->transactionId,
            'transaction_status' => $this->transactionStatus,
            'payment_method' => $this->paymentMethod,
            'ref_number' => $this->refNumber,
            'installment' => $this->installment,
            'card_type' => $this->cardType,
            'merchant_commission' => $this->merchantCommission,
            'user_commission' => $this->userCommission,
            'settlement_date' => $this->settlementDate?->format('Y-m-d H:i:s'),
        ];

        if (empty($columns)) {
            return $allFields;
        }

        $filteredFields = [];
        foreach ($columns as $column) {
            if (isset($allFields[$column])) {
                $filteredFields[$column] = $allFields[$column];
            }
        }

        return $filteredFields;
    }
}