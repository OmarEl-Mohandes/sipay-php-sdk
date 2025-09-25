<?php

declare(strict_types=1);

namespace Sipay\Resources;

use Sipay\Enums\ExportFormat;
use Sipay\Requests\ListTransactionsRequest;
use Sipay\Resources\Mapper\TransactionListMapper;
use Sipay\SipayResource;

class TransactionList extends SipayResource
{
    /** @var Transaction[] */
    private array $transactions = [];
    private int $totalCount = 0;
    private ?string $nextPageToken = null;
    private ?string $previousPageToken = null;

    /**
     * List transactions with filtering options
     */
    public function list(ListTransactionsRequest $request): self
    {
        $response = $this->request('post', '/api/transactions', $request);

        return $this->createMapper(TransactionListMapper::class, $response->getBody(), new self())
            ->mapJsonBody();
    }

    /**
     * Filter transactions by status
     */
    public function filterByStatus(string $status): array
    {
        return array_filter($this->transactions, function (Transaction $transaction) use ($status) {
            return $transaction->getStatus() === $status;
        });
    }

    /**
     * Filter transactions by type
     */
    public function filterByType(string $type): array
    {
        return array_filter($this->transactions, function (Transaction $transaction) use ($type) {
            return $transaction->getTransactionType() === $type;
        });
    }

    /**
     * Filter transactions by date range
     */
    public function filterByDateRange(string $startDate, string $endDate): array
    {
        return array_filter($this->transactions, function (Transaction $transaction) use ($startDate, $endDate) {
            $transactionDate = $transaction->getTransactionDate();
            if (!$transactionDate) {
                return false;
            }
            return $transactionDate >= $startDate && $transactionDate <= $endDate;
        });
    }

    /**
     * Filter transactions by customer ID
     */
    public function filterByCustomerId(string $customerId): array
    {
        return array_filter($this->transactions, function (Transaction $transaction) use ($customerId) {
            return $transaction->getCustomerId() === $customerId;
        });
    }

    /**
     * Export transactions to CSV format
     */
    public function exportToCSV(array $columns = null): string
    {
        $defaultColumns = [
            'transaction_date',
            'transaction_id',
            'merchant_order_id',
            'gateway_id',
            'amount',
            'currency',
            'status',
            'transaction_type',
            'total_fees'
        ];

        $columns = $columns ?: $defaultColumns;

        $csvData = [];

        // Add header row
        $csvData[] = $columns;

        // Add data rows
        foreach ($this->transactions as $transaction) {
            $row = [];
            $transactionArray = $transaction->toArray();

            foreach ($columns as $column) {
                $row[] = $transactionArray[$column] ?? '';
            }
            $csvData[] = $row;
        }

        // Convert to CSV string
        $output = fopen('php://temp', 'r+');
        foreach ($csvData as $row) {
            fputcsv($output, $row);
        }
        rewind($output);
        $csvString = stream_get_contents($output);
        fclose($output);

        return $csvString;
    }

    /**
     * Export transactions to JSON format
     */
    public function exportToJSON(array $columns = null): string
    {
        $data = [];

        foreach ($this->transactions as $transaction) {
            $transactionArray = $transaction->toArray();

            if ($columns) {
                $filteredData = [];
                foreach ($columns as $column) {
                    $filteredData[$column] = $transactionArray[$column] ?? null;
                }
                $data[] = $filteredData;
            } else {
                $data[] = $transactionArray;
            }
        }

        return json_encode($data, JSON_PRETTY_PRINT);
    }

    /**
     * Export transactions in specified format
     */
    public function export(string $format, array $columns = null): string
    {
        switch ($format) {
            case ExportFormat::CSV:
                return $this->exportToCSV($columns);
            case ExportFormat::JSON:
                return $this->exportToJSON($columns);
            default:
                throw new \InvalidArgumentException("Unsupported export format: {$format}");
        }
    }

    /**
     * Get paginated transactions based on filters
     */
    public function getPaginated(ListTransactionsRequest $request): array
    {
        $result = $this->list($request);

        return [
            'transactions' => $result->getTransactions(),
            'total_count' => $result->getTotalCount(),
            'has_next_page' => !empty($result->getNextPageToken()),
            'has_previous_page' => !empty($result->getPreviousPageToken()),
            'next_page_token' => $result->getNextPageToken(),
            'previous_page_token' => $result->getPreviousPageToken(),
        ];
    }

    /**
     * Get summary statistics for the transaction list
     */
    public function getSummary(): array
    {
        $totalAmount = 0;
        $totalFees = 0;
        $statusCounts = [];
        $typeCounts = [];

        foreach ($this->transactions as $transaction) {
            $totalAmount += $transaction->getAmount() ?: 0;
            $totalFees += $transaction->getTotalFees() ?: 0;

            $status = $transaction->getStatus();
            if ($status) {
                $statusCounts[$status] = ($statusCounts[$status] ?? 0) + 1;
            }

            $type = $transaction->getTransactionType();
            if ($type) {
                $typeCounts[$type] = ($typeCounts[$type] ?? 0) + 1;
            }
        }

        return [
            'total_transactions' => count($this->transactions),
            'total_amount' => $totalAmount,
            'total_fees' => $totalFees,
            'status_breakdown' => $statusCounts,
            'type_breakdown' => $typeCounts,
        ];
    }

    // Getters and Setters

    /**
     * @return Transaction[]
     */
    public function getTransactions(): array
    {
        return $this->transactions;
    }

    /**
     * @param Transaction[] $transactions
     */
    public function setTransactions(array $transactions): self
    {
        $this->transactions = $transactions;
        return $this;
    }

    public function addTransaction(Transaction $transaction): self
    {
        $this->transactions[] = $transaction;
        return $this;
    }

    public function getTotalCount(): int
    {
        return $this->totalCount;
    }

    public function setTotalCount(int $totalCount): self
    {
        $this->totalCount = $totalCount;
        return $this;
    }

    public function getNextPageToken(): ?string
    {
        return $this->nextPageToken;
    }

    public function setNextPageToken(?string $nextPageToken): self
    {
        $this->nextPageToken = $nextPageToken;
        return $this;
    }

    public function getPreviousPageToken(): ?string
    {
        return $this->previousPageToken;
    }

    public function setPreviousPageToken(?string $previousPageToken): self
    {
        $this->previousPageToken = $previousPageToken;
        return $this;
    }
}