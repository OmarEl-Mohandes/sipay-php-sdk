<?php

declare(strict_types=1);

namespace Sipay\Resources\Mapper;

use Sipay\Resources\Mapper\Contracts\JsonMapper;
use Sipay\Resources\Transaction;

/**
 * @property Transaction $resource
 */
class TransactionMapper extends SipayResourceMapper implements JsonMapper
{
    public function mapJsonBody(): Transaction
    {
        if (isset($this->jsonBody->transaction_id)) {
            $this->resource->setTransactionId($this->jsonBody->transaction_id);
        }
        if (isset($this->jsonBody->order_id)) {
            $this->resource->setOrderId($this->jsonBody->order_id);
        }
        if (isset($this->jsonBody->merchant_order_id)) {
            $this->resource->setMerchantOrderId($this->jsonBody->merchant_order_id);
        }
        if (isset($this->jsonBody->gateway_id)) {
            $this->resource->setGatewayId($this->jsonBody->gateway_id);
        }
        if (isset($this->jsonBody->customer_id)) {
            $this->resource->setCustomerId($this->jsonBody->customer_id);
        }
        if (isset($this->jsonBody->transaction_date)) {
            $this->resource->setTransactionDate($this->jsonBody->transaction_date);
        }
        if (isset($this->jsonBody->amount)) {
            $this->resource->setAmount((float) $this->jsonBody->amount);
        }
        if (isset($this->jsonBody->currency)) {
            $this->resource->setCurrency($this->jsonBody->currency);
        }
        if (isset($this->jsonBody->status)) {
            $this->resource->setStatus($this->jsonBody->status);
        }
        if (isset($this->jsonBody->transaction_type)) {
            $this->resource->setTransactionType($this->jsonBody->transaction_type);
        }
        if (isset($this->jsonBody->payment_method)) {
            $this->resource->setPaymentMethod($this->jsonBody->payment_method);
        }
        if (isset($this->jsonBody->cc_no)) {
            $this->resource->setCcNo($this->jsonBody->cc_no);
        }
        if (isset($this->jsonBody->merchant_commission)) {
            $this->resource->setMerchantCommission((float) $this->jsonBody->merchant_commission);
        }
        if (isset($this->jsonBody->user_commission)) {
            $this->resource->setUserCommission((float) $this->jsonBody->user_commission);
        }
        if (isset($this->jsonBody->total_fees)) {
            $this->resource->setTotalFees((float) $this->jsonBody->total_fees);
        }
        if (isset($this->jsonBody->settlement_date)) {
            $this->resource->setSettlementDate($this->jsonBody->settlement_date);
        }
        if (isset($this->jsonBody->installment)) {
            $this->resource->setInstallment((int) $this->jsonBody->installment);
        }
        if (isset($this->jsonBody->card_type)) {
            $this->resource->setCardType($this->jsonBody->card_type);
        }
        if (isset($this->jsonBody->ref_number)) {
            $this->resource->setRefNumber($this->jsonBody->ref_number);
        }
        if (isset($this->jsonBody->refunded_amount)) {
            $this->resource->setRefundedAmount((float) $this->jsonBody->refunded_amount);
        }

        return $this->resource;
    }
}