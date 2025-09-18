<?php

namespace App\Services\V1\Sales\OrderItem;

use App\Repositories\V1\PriceRepository;
use App\Repositories\V1\SalesOrderItemRepository;
use App\Repositories\V1\SalesOrderRepository;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpKernel\Exception\HttpException;

class StoreService
{
    protected PriceRepository $priceRepository;
    protected SalesOrderRepository $salesOrderRepository;
    protected SalesOrderItemRepository $salesOrderItemRepository;
    public function __construct(
        PriceRepository $priceRepository,
        SalesOrderRepository $salesOrderRepository,
        SalesOrderItemRepository $salesOrderItemRepository
    )
    {
        $this->priceRepository = $priceRepository;
        $this->salesOrderRepository = $salesOrderRepository;
        $this->salesOrderItemRepository = $salesOrderItemRepository;
    }

    /**
     *
     * @param array $request
     * @param int $salesOrderId
     * @return array
     */
    public function __invoke(array $request, int $salesOrderId): array
    {
        $this->validate($salesOrderId);
        $itemPrice = $this->getPrice($request['item_id']);
        // $table->foreignId('sales_order_id')->references('id')->on('sales_orders')->cascadeOnDelete();
        // $table->unsignedBigInteger('item_id');
        // $table->decimal('quantity');
        // $table->decimal('price', 14, 2);
        // $table->decimal('discount', 14, 2)->default(0);
        // $table->decimal('cost_per_unit', 14, 2);
        // $table->decimal('total', 14, 2);
        $quantity = $request['quantity'];
        $price = $itemPrice->cost_price;
        $costPerUnit = $quantity * $price;
        $discount = 0;
        $total = $costPerUnit - $discount;
        $request = array_merge_recursive($request, [
            'sales_order_id' => $salesOrderId,
            'price' => $price,
            'discount' => $discount,
            'cost_per_unit' => $costPerUnit,
            'total' => $total,
        ]);
        return $this->salesOrderItemRepository->store($request)->toArray();
    }

    /**
     * Validate exists sales order
     *
     * @param int $id
     * @return void
     */
    protected function validate(int $id): void
    {
        $this->salesOrderRepository
            ->throw()
            ->show(['id' => $id]);
    }

    /**
     *
     * @param int $itemId
     * @return Model
     */
    protected function getPrice(int $itemId): Model
    {
        $price = $this->priceRepository->show(['item_id' => $itemId]);
        if (!$price) {
            throw new HttpException(422, 'Price not yet determined');
        }
        return $price;
    }
}