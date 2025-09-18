<?php

namespace App\Services\V1\Sales\Order;

use App\Repositories\V1\SalesOrderRepository;

class ShowService
{
    protected SalesOrderRepository $salesOrderRepository;
    public function __construct(SalesOrderRepository $salesOrderRepository)
    {
        $this->salesOrderRepository = $salesOrderRepository;
    }

    /**
     *
     * @param array $request
     * @return array
     */
    public function __invoke(array $request): array
    {
        return $this->salesOrderRepository
            ->with(['contact.detail', 'salesOrderItems', 'salesOrderItems.item', 'salesOrderItems.receiveOrderItems'])
            ->throw()
            ->show($request)
            ->toArray();
    }
}