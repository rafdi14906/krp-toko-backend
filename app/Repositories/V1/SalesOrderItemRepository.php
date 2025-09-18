<?php

namespace App\Repositories\V1;

use App\Models\SalesOrderItem;

class SalesOrderItemRepository extends Repository
{
    public function __construct(SalesOrderItem $salesOrderItem)
    {
        parent::__construct($salesOrderItem);
    }
}