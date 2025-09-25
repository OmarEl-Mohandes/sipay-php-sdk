<?php

declare(strict_types=1);

namespace Sipay\Resources\Mapper;

use Sipay\Resources\Mapper\Contracts\JsonMapper;
use Sipay\Resources\Transaction;
use Sipay\Resources\TransactionList;

/**
 * @property TransactionList $resource
 */
class TransactionListMapper extends SipayResourceMapper implements JsonMapper
{
    public function mapJsonBody(): TransactionList
    {
        if (isset($this->jsonBody->total_count)) {
            $this->resource->setTotalCount((int) $this->jsonBody->total_count);
        }

        if (isset($this->jsonBody->next_page_token)) {
            $this->resource->setNextPageToken($this->jsonBody->next_page_token);
        }

        if (isset($this->jsonBody->previous_page_token)) {
            $this->resource->setPreviousPageToken($this->jsonBody->previous_page_token);
        }

        if (isset($this->jsonBody->transactions) && is_array($this->jsonBody->transactions)) {
            $transactions = [];

            foreach ($this->jsonBody->transactions as $transactionData) {
                $transaction = new Transaction();
                $transactionMapper = new TransactionMapper(json_encode($transactionData), $transaction);
                $transactions[] = $transactionMapper->mapJsonBody();
            }

            $this->resource->setTransactions($transactions);
        }

        return $this->resource;
    }
}