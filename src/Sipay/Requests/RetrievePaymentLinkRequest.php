<?php

declare(strict_types=1);

namespace Sipay\Requests;

use Sipay\JsonBuilder;
use Sipay\RequestPayload;
use Sipay\RequestStringBuilder;

class RetrievePaymentLinkRequest extends RequestPayload
{
    private string $linkId;

    public function getLinkId(): string
    {
        return $this->linkId;
    }

    public function setLinkId(string $linkId): self
    {
        $this->linkId = $linkId;

        return $this;
    }

    public function getJsonObject()
    {
        return JsonBuilder::create()
            ->add("merchant_key", $this->getMerchantKey())
            ->add("link_id", $this->getLinkId())
            ->getObject();
    }

    public function toPKIRequestString()
    {
        return RequestStringBuilder::create()
            ->append("merchant_key", $this->getMerchantKey())
            ->append("link_id", $this->getLinkId())
            ->getRequestString();
    }
}