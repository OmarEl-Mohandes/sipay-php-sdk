<?php

declare(strict_types=1);

namespace Sipay\Resources\Mapper;

use Sipay\Resources\Mapper\Contracts\JsonMapper;
use Sipay\Resources\TransactionItem;
use Sipay\Resources\TransactionList;

/**
 * @property TransactionList $resource
 */
class TransactionListMapper extends SipayResourceMapper implements JsonMapper
{
    public function mapJsonBody(): TransactionList
    {
        // Map pagination info
        if (isset($this->jsonBody->total_count)) {
            $this->resource->setTotalCount((int) $this->jsonBody->total_count);
        }

        if (isset($this->jsonBody->current_page)) {
            $this->resource->setCurrentPage((int) $this->jsonBody->current_page);
        }

        if (isset($this->jsonBody->total_pages)) {
            $this->resource->setTotalPages((int) $this->jsonBody->total_pages);
        }

        if (isset($this->jsonBody->page_size)) {
            $this->resource->setPageSize((int) $this->jsonBody->page_size);
        }

        if (isset($this->jsonBody->has_next_page)) {
            $this->resource->setHasNextPage((bool) $this->jsonBody->has_next_page);
        }

        if (isset($this->jsonBody->has_previous_page)) {
            $this->resource->setHasPreviousPage((bool) $this->jsonBody->has_previous_page);
        }

        // Map transactions array
        if (isset($this->jsonBody->transactions) && is_array($this->jsonBody->transactions)) {
            $transactions = [];
            foreach ($this->jsonBody->transactions as $transactionData) {
                $transaction = new TransactionItem();
                $transactions[] = $this->mapTransactionItem($transaction, $transactionData);
            }
            $this->resource->setTransactions($transactions);
        }

        return $this->resource;
    }

    private function mapTransactionItem(TransactionItem $transaction, $data): TransactionItem
    {
        if (isset($data->transaction_id)) {
            $transaction->setTransactionId((string) $data->transaction_id);
        }

        if (isset($data->order_id)) {
            $transaction->setOrderId((string) $data->order_id);
        }

        if (isset($data->invoice_id)) {
            $transaction->setInvoiceId((string) $data->invoice_id);
        }

        if (isset($data->customer_id)) {
            $transaction->setCustomerId((string) $data->customer_id);
        }

        if (isset($data->amount)) {
            $transaction->setAmount((float) $data->amount);
        }

        if (isset($data->currency)) {
            $transaction->setCurrency((string) $data->currency);
        }

        if (isset($data->status)) {
            $transaction->setStatus((int) $data->status);
        }

        if (isset($data->transaction_type)) {
            $transaction->setTransactionType((string) $data->transaction_type);
        }

        if (isset($data->payment_status)) {
            $transaction->setPaymentStatus((int) $data->payment_status);
        }

        if (isset($data->payment_method)) {
            $transaction->setPaymentMethod((string) $data->payment_method);
        }

        if (isset($data->card_number)) {
            $transaction->setCardNumber((string) $data->card_number);
        }

        if (isset($data->card_type)) {
            $transaction->setCardType((string) $data->card_type);
        }

        if (isset($data->transaction_date)) {
            $transaction->setTransactionDate((string) $data->transaction_date);
        }

        if (isset($data->settlement_date)) {
            $transaction->setSettlementDate((string) $data->settlement_date);
        }

        if (isset($data->merchant_commission)) {
            $transaction->setMerchantCommission((float) $data->merchant_commission);
        }

        if (isset($data->user_commission)) {
            $transaction->setUserCommission((float) $data->user_commission);
        }

        if (isset($data->total_refunded_amount)) {
            $transaction->setTotalRefundedAmount((float) $data->total_refunded_amount);
        }

        if (isset($data->installment)) {
            $transaction->setInstallment((int) $data->installment);
        }

        if (isset($data->message)) {
            $transaction->setMessage((string) $data->message);
        }

        if (isset($data->ref_number)) {
            $transaction->setRefNumber((string) $data->ref_number);
        }

        return $transaction;
    }
}