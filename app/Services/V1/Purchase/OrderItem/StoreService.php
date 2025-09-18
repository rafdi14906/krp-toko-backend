<?php

namespace App\Services\V1\Purchase\OrderItem;

use App\Repositories\V1\PriceRepository;
use App\Repositories\V1\PurchaseOrderItemRepository;
use App\Repositories\V1\PurchaseOrderRepository;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpKernel\Exception\HttpException;

class StoreService
{
    protected PriceRepository $priceRepository;
    protected PurchaseOrderRepository $purchaseOrderRepository;
    protected PurchaseOrderItemRepository $purchaseOrderItemRepository;
    public function __construct(
        PriceRepository $priceRepository,
        PurchaseOrderRepository $purchaseOrderRepository,
        PurchaseOrderItemRepository $purchaseOrderItemRepository
    )
    {
        $this->priceRepository = $priceRepository;
        $this->purchaseOrderRepository = $purchaseOrderRepository;
        $this->purchaseOrderItemRepository = $purchaseOrderItemRepository;
    }

    /**
     *
     * @param array $request
     * @param int $purchaseOrderId
     * @return array
     */
    public function __invoke(array $request, int $purchaseOrderId): array
    {
        $this->validate($purchaseOrderId);
        $itemPrice = $this->getPrice($request['item_id']);
        // $table->foreignId('purchase_order_id')->references('id')->on('purchase_orders')->cascadeOnDelete();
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
            'purchase_order_id' => $purchaseOrderId,
            'price' => $price,
            'discount' => $discount,
            'cost_per_unit' => $costPerUnit,
            'total' => $total,
        ]);
        return $this->purchaseOrderItemRepository->store($request)->toArray();
    }

    /**
     * Validate exists purchase order
     *
     * @param int $id
     * @return void
     */
    protected function validate(int $id): void
    {
        $this->purchaseOrderRepository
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