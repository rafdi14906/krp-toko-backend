<?php

namespace App\Enums\PurchaseOrder;

enum ProgressStatus: string
{
    case DRAFT = 'draft';
    case PARTIALLY_RECEIVED = 'partially_received';
    case RECEIVED = 'received';
    case CLOSED = 'closed';

    public function label(): string
    {
        return match($this) {
            self::DRAFT => 'Draft',
            self::PARTIALLY_RECEIVED => 'Diterima sebagian',
            self::RECEIVED => 'Diterima',
            self::CLOSED => 'Ditutup',
        };
    }
}
