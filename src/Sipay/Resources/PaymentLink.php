<?php

declare(strict_types=1);

namespace Sipay\Resources;

use Sipay\Models\PaymentLinkInvoice;
use Sipay\Models\PaymentLinkInvoiceItem;
use Sipay\Requests\CreatePaymentLinkRequest;
use Sipay\Requests\RetrievePaymentLinkRequest;
use Sipay\Resources\Mapper\PaymentLinkMapper;
use Sipay\SipayResource;

class PaymentLink extends SipayResource
{
    private $successMessage;

    private $link;

    private $orderId;

    public function generate(CreatePaymentLinkRequest $request): self
    {
        $response = $this->request('post', '/purchase/link', $request);

        return $this->createMapper(PaymentLinkMapper::class, $response->getBody(), new self())
            ->mapJsonBody();
    }

    public function getSuccessMessage()
    {
        return $this->successMessage;
    }

    public function setSuccessMessage($successMessage)
    {
        $this->successMessage = $successMessage;

        return $this;
    }

    public function getLink()
    {
        return $this->link;
    }

    public function setLink($link)
    {
        $this->link = $link;

        return $this;
    }

    public function getOrderId()
    {
        return $this->orderId;
    }

    public function setOrderId($orderId)
    {
        $this->orderId = $orderId;

        return $this;
    }

    /**
     * Create a payment link with array parameters
     *
     * @param array $params Parameters containing amount, currency, description, expires_at, metadata, redirect_urls, installments etc.
     * @return self
     */
    public function create(array $params): self
    {
        // Create PaymentLinkInvoice from array parameters
        $invoice = new PaymentLinkInvoice($this->options);

        // Set basic invoice properties
        if (isset($params['amount'])) {
            $invoice->setTotal($params['amount']);
        }
        if (isset($params['currency'])) {
            $invoice->setCurrencyCode($params['currency']);
        }
        if (isset($params['description'])) {
            $invoice->setInvoiceDescription($params['description']);
        }
        if (isset($params['installments'])) {
            $invoice->setMaxInstallment((string)$params['installments']);
        }

        // Handle invoice ID generation if not provided
        $invoiceId = $params['invoice_id'] ?? 'invoice-' . time() . '-' . rand(100, 999);
        $invoice->setInvoiceId($invoiceId);

        // Handle redirect URLs
        if (isset($params['redirect_urls'])) {
            if (isset($params['redirect_urls']['return_url'])) {
                $invoice->setReturnUrl($params['redirect_urls']['return_url']);
            }
            if (isset($params['redirect_urls']['cancel_url'])) {
                $invoice->setCancelUrl($params['redirect_urls']['cancel_url']);
            }
        }

        // Handle billing information
        if (isset($params['billing'])) {
            $billing = $params['billing'];
            if (isset($billing['address1'])) $invoice->setBillAddress1($billing['address1']);
            if (isset($billing['address2'])) $invoice->setBillAddress2($billing['address2']);
            if (isset($billing['city'])) $invoice->setBillCity($billing['city']);
            if (isset($billing['postcode'])) $invoice->setBillPostcode($billing['postcode']);
            if (isset($billing['state'])) $invoice->setBillState($billing['state']);
            if (isset($billing['country'])) $invoice->setBillCountry($billing['country']);
            if (isset($billing['phone'])) $invoice->setBillPhone($billing['phone']);
            if (isset($billing['email'])) $invoice->setBillEmail($billing['email']);
        }

        // Handle items if provided
        if (isset($params['items']) && is_array($params['items'])) {
            $invoiceItems = [];
            foreach ($params['items'] as $itemData) {
                $item = new PaymentLinkInvoiceItem($this->options);
                if (isset($itemData['name'])) $item->setName($itemData['name']);
                if (isset($itemData['price'])) $item->setPrice($itemData['price']);
                if (isset($itemData['quantity'])) $item->setQuantity($itemData['quantity']);
                if (isset($itemData['description'])) $item->setDescription($itemData['description']);
                $invoiceItems[] = $item;
            }
            $invoice->setItems($invoiceItems);
        }

        // Handle metadata and other optional fields
        if (isset($params['order_type'])) $invoice->setOrderType($params['order_type']);
        if (isset($params['transaction_type'])) $invoice->setTransactionType($params['transaction_type']);
        if (isset($params['discount'])) $invoice->setDiscount($params['discount']);
        if (isset($params['coupon'])) $invoice->setCoupon($params['coupon']);

        // Create the request
        $request = new CreatePaymentLinkRequest($this->options);
        $request->setInvoice($invoice);

        // Set customer name and surname
        if (isset($params['customer'])) {
            if (isset($params['customer']['name'])) {
                $request->setName($params['customer']['name']);
            }
            if (isset($params['customer']['surname'])) {
                $request->setSurname($params['customer']['surname']);
            }
        }

        // Use the existing generate method
        return $this->generate($request);
    }

    /**
     * Retrieve payment link details by link ID
     *
     * @param string $linkId The payment link ID to retrieve
     * @return self
     */
    public function get(string $linkId): self
    {
        $request = new RetrievePaymentLinkRequest($this->options);
        $request->setLinkId($linkId);

        $response = $this->request('post', '/purchase/link/status', $request);

        return $this->createMapper(PaymentLinkMapper::class, $response->getBody(), new self())
            ->mapJsonBody();
    }
}
