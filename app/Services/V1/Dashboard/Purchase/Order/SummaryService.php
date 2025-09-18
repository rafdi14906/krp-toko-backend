<?php

namespace App\Services\V1\Dashboard\Purchase\Order;

use App\Enums\PurchaseOrder\ProgressStatus;
use App\Repositories\V1\PurchaseOrderRepository;
use Laravel\Octane\Facades\Octane;

class SummaryService
{
    protected PurchaseOrderRepository $purchaseOrderRepository;
    public function __construct(
        PurchaseOrderRepository $purchaseOrderRepository
    )
    {
        $this->purchaseOrderRepository = $purchaseOrderRepository;
    }

    /**
     *
     * @return array{total_order: mixed, draft: mixed, partially_received: mixed, received: mixed, closed: mixed}
     */
    public function __invoke()
    {
        [$totalOrderByStatus, $totalOrder] = Octane::concurrently([
            fn () => $this->purchaseOrderRepository->summary(),
            fn () => $this->purchaseOrderRepository->count([])
        ]);

        return [
            'total_order' => $totalOrder,
            'draft' => $totalOrderByStatus[ProgressStatus::DRAFT->value] ?? 0,
            'partially_received' => $totalOrderByStatus[ProgressStatus::PARTIALLY_RECEIVED->value] ?? 0,
            'received' => $totalOrderByStatus[ProgressStatus::RECEIVED->value] ?? 0,
            'closed' => $totalOrderByStatus[ProgressStatus::CLOSED->value] ?? 0,
        ];
    }
}