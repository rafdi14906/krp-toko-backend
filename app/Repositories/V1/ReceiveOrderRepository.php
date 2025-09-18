<?php

namespace App\Repositories\V1;

use App\Models\ReceiveOrder;

class ReceiveOrderRepository extends Repository
{
    public function __construct(ReceiveOrder $receiveOrder)
    {
        $this->model = $receiveOrder;
    }
}