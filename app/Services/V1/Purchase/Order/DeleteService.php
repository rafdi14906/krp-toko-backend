<?php

namespace App\Services\V1\Purchase\Order;

use App\Repositories\V1\PurchaseOrderRepository;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class DeleteService
{
    protected PurchaseOrderRepository $purchaseOrderRepository;
    public function __construct(PurchaseOrderRepository $purchaseOrderRepository)
    {
        $this->purchaseOrderRepository = $purchaseOrderRepository;
    }

    /**
     *
     * @param array $request
     * @return void
     */
    public function __invoke(array $request): void
    {
        $data = $this->purchaseOrderRepository->throw()->show($request);
        if ($data->status !== 'draft') {
            throw new BadRequestHttpException('Only draft status can be deleted');
        }
        $this->purchaseOrderRepository->delete($request);
    }
}