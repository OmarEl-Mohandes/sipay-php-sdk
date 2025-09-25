<?php

declare(strict_types=1);

namespace Sipay\Enums;

final class TransactionStatus
{
    public const SUCCESSFUL = 'successful';
    public const FAILED = 'failed';
    public const PENDING = 'pending';
    public const CANCELLED = 'cancelled';
    public const REFUNDED = 'refunded';
    public const PARTIALLY_REFUNDED = 'partially_refunded';
}