<?php

namespace App\Repositories\V1;

use App\Models\ReceiveOrderItem;

class ReceiveOrderItemRepository extends Repository
{
    public function __construct(ReceiveOrderItem $receiveOrderItem)
    {
        $this->model = $receiveOrderItem;
    }
}