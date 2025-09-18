<?php

namespace App\Services\V1\Purchase\Order;

use App\Repositories\V1\PurchaseOrderRepository;

class ShowService
{
    protected PurchaseOrderRepository $purchaseOrderRepository;
    public function __construct(PurchaseOrderRepository $purchaseOrderRepository)
    {
        $this->purchaseOrderRepository = $purchaseOrderRepository;
    }

    /**
     *
     * @param array $request
     * @return array
     */
    public function __invoke(array $request): array
    {
        return $this->purchaseOrderRepository
            ->with(['contact.detail', 'purchaseOrderItems', 'purchaseOrderItems.item', 'purchaseOrderItems.receiveOrderItems'])
            ->throw()
            ->show($request)
            ->toArray();
    }
}