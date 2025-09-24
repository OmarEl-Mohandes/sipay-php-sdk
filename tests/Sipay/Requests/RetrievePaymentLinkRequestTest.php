<?php

declare(strict_types=1);

namespace Sipay\Requests;

use Sipay\TestCase;

class RetrievePaymentLinkRequestTest extends TestCase
{
    private $request;

    protected function setUp(): void
    {
        $options = $this->createTestOptions();
        $this->request = new RetrievePaymentLinkRequest($options);
    }

    public function testGetJsonObject(): void
    {
        $this->request->setLinkId('test-link-123');

        $result = $this->request->getJsonObject();

        $this->assertIsArray($result);
        $this->assertArrayHasKey('merchant_key', $result);
        $this->assertArrayHasKey('link_id', $result);
        $this->assertEquals('test_merchant_key', $result['merchant_key']);
        $this->assertEquals('test-link-123', $result['link_id']);
    }

    public function testToPKIRequestString(): void
    {
        $this->request->setLinkId('test-link-456');

        $result = $this->request->toPKIRequestString();

        $this->assertIsString($result);
        $this->assertStringContainsString('merchant_key=test_merchant_key', $result);
        $this->assertStringContainsString('link_id=test-link-456', $result);
    }

    public function testLinkIdGetterAndSetter(): void
    {
        $linkId = 'payment-link-789';

        $this->request->setLinkId($linkId);

        $this->assertEquals($linkId, $this->request->getLinkId());
    }
}