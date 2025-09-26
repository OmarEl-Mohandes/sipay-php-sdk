<?php

declare(strict_types=1);

namespace Sipay\Resources;

use Sipay\Requests\RetrieveTransactionListRequest;
use Sipay\Resources\Mapper\TransactionListMapper;
use Sipay\SipayResource;

class TransactionList extends SipayResource
{
    private array $transactions = [];
    private ?int $totalCount = null;
    private ?int $currentPage = null;
    private ?int $totalPages = null;
    private ?int $pageSize = null;
    private ?bool $hasNextPage = null;
    private ?bool $hasPreviousPage = null;

    public function retrieve(RetrieveTransactionListRequest $request): self
    {
        $response = $this->request('post', '/api/gettransactions', $request);

        return $this->createMapper(TransactionListMapper::class, $response->getBody(), new self())
            ->mapJsonBody();
    }

    public function getTransactions(): array
    {
        return $this->transactions;
    }

    public function setTransactions(array $transactions): self
    {
        $this->transactions = $transactions;

        return $this;
    }

    public function getTotalCount(): ?int
    {
        return $this->totalCount;
    }

    public function setTotalCount(?int $totalCount): self
    {
        $this->totalCount = $totalCount;

        return $this;
    }

    public function getCurrentPage(): ?int
    {
        return $this->currentPage;
    }

    public function setCurrentPage(?int $currentPage): self
    {
        $this->currentPage = $currentPage;

        return $this;
    }

    public function getTotalPages(): ?int
    {
        return $this->totalPages;
    }

    public function setTotalPages(?int $totalPages): self
    {
        $this->totalPages = $totalPages;

        return $this;
    }

    public function getPageSize(): ?int
    {
        return $this->pageSize;
    }

    public function setPageSize(?int $pageSize): self
    {
        $this->pageSize = $pageSize;

        return $this;
    }

    public function getHasNextPage(): ?bool
    {
        return $this->hasNextPage;
    }

    public function setHasNextPage(?bool $hasNextPage): self
    {
        $this->hasNextPage = $hasNextPage;

        return $this;
    }

    public function getHasPreviousPage(): ?bool
    {
        return $this->hasPreviousPage;
    }

    public function setHasPreviousPage(?bool $hasPreviousPage): self
    {
        $this->hasPreviousPage = $hasPreviousPage;

        return $this;
    }
}