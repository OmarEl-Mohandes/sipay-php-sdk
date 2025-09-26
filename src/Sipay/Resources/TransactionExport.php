<?php

declare(strict_types=1);

namespace Sipay\Resources;

use DateTime;
use Sipay\Exceptions\InvalidArgumentException;
use Sipay\Models\TransactionData;
use Sipay\Requests\TransactionExportRequest;
use Sipay\SipayResource;

class TransactionExport extends SipayResource
{
    /**
     * Export transactions in the specified format (CSV or JSON).
     *
     * @param TransactionExportRequest $request The export request with filters and options
     * @return string The exported data as a string
     */
    public function export(TransactionExportRequest $request): string
    {
        $transactions = $this->getTransactionData($request);

        return match ($request->getFormat()) {
            'csv' => $this->exportToCsv($transactions, $request->getColumns()),
            'json' => $this->exportToJson($transactions, $request->getColumns()),
            default => throw new InvalidArgumentException('Unsupported export format: ' . $request->getFormat()),
        };
    }

    /**
     * Export transactions as CSV format.
     *
     * @param array $transactions Array of TransactionData objects
     * @param array $columns Columns to include in export
     * @return string CSV formatted data
     */
    public function exportToCsv(array $transactions, array $columns = []): string
    {
        if (empty($transactions)) {
            return '';
        }

        $csvOutput = [];

        // Get headers from first transaction or use all available columns
        $firstTransaction = reset($transactions);
        $headers = array_keys($firstTransaction->toArray($columns));

        // Add CSV header row
        $csvOutput[] = $this->formatCsvRow($headers);

        // Add data rows
        foreach ($transactions as $transaction) {
            $row = array_values($transaction->toArray($columns));
            $csvOutput[] = $this->formatCsvRow($row);
        }

        return implode("\n", $csvOutput);
    }

    /**
     * Export transactions as JSON format.
     *
     * @param array $transactions Array of TransactionData objects
     * @param array $columns Columns to include in export
     * @return string JSON formatted data
     */
    public function exportToJson(array $transactions, array $columns = []): string
    {
        $jsonData = [];

        foreach ($transactions as $transaction) {
            $jsonData[] = $transaction->toArray($columns);
        }

        return json_encode([
            'total_count' => count($transactions),
            'transactions' => $jsonData,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Get transaction data based on the export request parameters.
     * This is a mock implementation - in a real scenario, this would make API calls
     * to retrieve transaction data from the payment gateway.
     *
     * @param TransactionExportRequest $request The export request
     * @return array Array of TransactionData objects
     */
    protected function getTransactionData(TransactionExportRequest $request): array
    {
        // In a real implementation, this method would make API calls to retrieve
        // transaction data from the payment gateway. For now, we'll return a mock
        // dataset to demonstrate the functionality.

        $transactions = [];

        // Create sample transaction data for demonstration
        $sampleTransactions = $this->createSampleTransactions();

        // Apply filters based on request parameters
        $filteredTransactions = $this->applyFilters($sampleTransactions, $request);

        // Apply limit if specified
        if ($request->getLimit() !== null) {
            $filteredTransactions = array_slice($filteredTransactions, 0, $request->getLimit());
        }

        return $filteredTransactions;
    }

    /**
     * Create sample transaction data for demonstration purposes.
     *
     * @return array Array of TransactionData objects
     */
    protected function createSampleTransactions(): array
    {
        $transactions = [];

        // Sample transaction 1
        $transaction1 = new TransactionData($this->getOptions());
        $transaction1
            ->setTransactionDate(new DateTime('2024-01-15 14:30:25'))
            ->setAmount('150.75')
            ->setCurrency('TRY')
            ->setMerchantOrderId('ORD-001')
            ->setGatewayId('GW-123456')
            ->setFees('3.50')
            ->setTransactionId('TXN-789012')
            ->setTransactionStatus('APPROVED')
            ->setPaymentMethod('CREDIT_CARD')
            ->setRefNumber('REF-456789')
            ->setInstallment('1')
            ->setCardType('VISA')
            ->setMerchantCommission('2.25')
            ->setUserCommission('0.00')
            ->setSettlementDate(new DateTime('2024-01-16 10:00:00'));

        $transactions[] = $transaction1;

        // Sample transaction 2
        $transaction2 = new TransactionData($this->getOptions());
        $transaction2
            ->setTransactionDate(new DateTime('2024-01-16 16:45:12'))
            ->setAmount('89.99')
            ->setCurrency('USD')
            ->setMerchantOrderId('ORD-002')
            ->setGatewayId('GW-123457')
            ->setFees('2.15')
            ->setTransactionId('TXN-789013')
            ->setTransactionStatus('APPROVED')
            ->setPaymentMethod('CREDIT_CARD')
            ->setRefNumber('REF-456790')
            ->setInstallment('3')
            ->setCardType('MASTERCARD')
            ->setMerchantCommission('1.35')
            ->setUserCommission('0.50')
            ->setSettlementDate(new DateTime('2024-01-17 10:00:00'));

        $transactions[] = $transaction2;

        // Sample transaction 3 (declined)
        $transaction3 = new TransactionData($this->getOptions());
        $transaction3
            ->setTransactionDate(new DateTime('2024-01-17 09:20:33'))
            ->setAmount('299.50')
            ->setCurrency('EUR')
            ->setMerchantOrderId('ORD-003')
            ->setGatewayId('GW-123458')
            ->setFees('0.00')
            ->setTransactionId('TXN-789014')
            ->setTransactionStatus('DECLINED')
            ->setPaymentMethod('CREDIT_CARD')
            ->setRefNumber('REF-456791')
            ->setInstallment('1')
            ->setCardType('AMEX')
            ->setMerchantCommission('0.00')
            ->setUserCommission('0.00')
            ->setSettlementDate(null);

        $transactions[] = $transaction3;

        return $transactions;
    }

    /**
     * Apply filters to transaction data based on request parameters.
     *
     * @param array $transactions Array of TransactionData objects
     * @param TransactionExportRequest $request The export request
     * @return array Filtered array of TransactionData objects
     */
    protected function applyFilters(array $transactions, TransactionExportRequest $request): array
    {
        $filtered = $transactions;

        // Date range filter
        if ($request->getStartDate() !== null || $request->getEndDate() !== null) {
            $filtered = array_filter($filtered, function (TransactionData $transaction) use ($request) {
                $transactionDate = $transaction->getTransactionDate();
                if ($transactionDate === null) {
                    return false;
                }

                if ($request->getStartDate() !== null && $transactionDate < $request->getStartDate()) {
                    return false;
                }

                if ($request->getEndDate() !== null && $transactionDate > $request->getEndDate()) {
                    return false;
                }

                return true;
            });
        }

        // Transaction status filter
        if ($request->getTransactionStatus() !== null) {
            $filtered = array_filter($filtered, function (TransactionData $transaction) use ($request) {
                return $transaction->getTransactionStatus() === $request->getTransactionStatus();
            });
        }

        // Currency filter
        if ($request->getCurrency() !== null) {
            $filtered = array_filter($filtered, function (TransactionData $transaction) use ($request) {
                return $transaction->getCurrency() === $request->getCurrency();
            });
        }

        // Payment method filter
        if ($request->getPaymentMethod() !== null) {
            $filtered = array_filter($filtered, function (TransactionData $transaction) use ($request) {
                return $transaction->getPaymentMethod() === $request->getPaymentMethod();
            });
        }

        return array_values($filtered); // Re-index array
    }

    /**
     * Format a CSV row with proper escaping.
     *
     * @param array $fields Array of field values
     * @return string Formatted CSV row
     */
    protected function formatCsvRow(array $fields): string
    {
        $escapedFields = array_map(function ($field) {
            // Convert null values to empty strings
            if ($field === null) {
                $field = '';
            }

            // Convert to string
            $field = (string) $field;

            // Escape quotes and wrap in quotes if necessary
            if (strpos($field, '"') !== false || strpos($field, ',') !== false || strpos($field, "\n") !== false) {
                $field = '"' . str_replace('"', '""', $field) . '"';
            }

            return $field;
        }, $fields);

        return implode(',', $escapedFields);
    }
}