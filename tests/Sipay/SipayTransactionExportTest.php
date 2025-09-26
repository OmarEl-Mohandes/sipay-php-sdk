<?php

declare(strict_types=1);

namespace Sipay;

use Sipay\Resources\TransactionExport;
use Sipay\Sipay;
use Sipay\TestCase;

class SipayTransactionExportTest extends TestCase
{
    private Sipay $sipay;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sipay = new Sipay($this->createTestOptions());
    }

    public function testTransactionExportResourceReturnsTransactionExportInstance(): void
    {
        $transactionExport = $this->sipay->transactionExportResource();

        $this->assertInstanceOf(TransactionExport::class, $transactionExport);
    }

    public function testTransactionExportResourceHasCorrectOptions(): void
    {
        $transactionExport = $this->sipay->transactionExportResource();

        $this->assertEquals($this->sipay->getOptions(), $transactionExport->getOptions());
    }
}