<?php

namespace App\Repositories\V1;

use App\Models\PurchaseOrderItem;

class PurchaseOrderItemRepository extends Repository
{
    public function __construct(PurchaseOrderItem $purchaseOrderItem)
    {
        parent::__construct($purchaseOrderItem);
    }
}