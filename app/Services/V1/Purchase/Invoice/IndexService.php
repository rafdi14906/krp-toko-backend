<?php

namespace App\Services\V1\Purchase\Order\Invoice;

use App\Repositories\V1\PurchaseOrderRepository;
use App\Repositories\V1\ReceiveOrderRepository;

class IndexService
{
    protected PurchaseOrderRepository $purchaseOrderRepository;
    protected ReceiveOrderRepository $receiveOrderRepository;
    public function __construct(
        PurchaseOrderRepository $purchaseOrderRepository,
        ReceiveOrderRepository $receiveOrderRepository
    )
    {
        $this->purchaseOrderRepository = $purchaseOrderRepository;
        $this->receiveOrderRepository = $receiveOrderRepository;
    }

    public function __invoke(): array
    {
        return [];
    }
}