<?php

namespace App\Services\V1\Sales\Order;

use App\Repositories\V1\SalesOrderRepository;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class DeleteService
{
    protected SalesOrderRepository $salesOrderRepository;
    public function __construct(SalesOrderRepository $salesOrderRepository)
    {
        $this->salesOrderRepository = $salesOrderRepository;
    }

    /**
     *
     * @param array $request
     * @return void
     */
    public function __invoke(array $request): void
    {
        $data = $this->salesOrderRepository->throw()->show($request);
        if ($data->status !== 'draft') {
            throw new BadRequestHttpException('Only draft status can be deleted');
        }
        $this->salesOrderRepository->delete($request);
    }
}