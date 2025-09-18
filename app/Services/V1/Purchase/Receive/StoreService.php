<?php

namespace App\Services\V1\Purchase\Receive;

use App\Enums\InventoryTransaction\ReffType as InventoryTrxReffType;
use App\Enums\InventoryTransaction\Type;
use App\Enums\ItemBatch\ReffType as ItemBatchReffType;
use App\Enums\PurchaseOrder\ProgressStatus;
use App\Helpers\NumberingHelper;
use App\Models\ItemBatch;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\ReceiveOrder;
use App\Models\ReceiveOrderItem;
use App\Repositories\V1\InventoryTransactionRepository;
use App\Repositories\V1\ItemBatchRepository;
use App\Repositories\V1\ItemRepository;
use App\Repositories\V1\PurchaseOrderRepository;
use App\Repositories\V1\ReceiveOrderItemRepository;
use App\Repositories\V1\ReceiveOrderRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StoreService
{
    protected ItemRepository $itemRepository;
    protected ItemBatchRepository $itemBatchRepository;
    protected InventoryTransactionRepository $inventoryTransactionRepository;
    protected PurchaseOrderRepository $purchaseOrderRepository;
    protected ReceiveOrderRepository $receiveOrderRepository;
    protected ReceiveOrderItemRepository $receiveOrderItemRepository;
    public function __construct(
        ItemRepository $itemRepository,
        ItemBatchRepository $itemBatchRepository,
        InventoryTransactionRepository $inventoryTransactionRepository,
        PurchaseOrderRepository $purchaseOrderRepository,
        ReceiveOrderRepository $receiveOrderRepository,
        ReceiveOrderItemRepository $receiveOrderItemRepository
    ) {
        $this->itemRepository = $itemRepository;
        $this->itemBatchRepository = $itemBatchRepository;
        $this->inventoryTransactionRepository = $inventoryTransactionRepository;
        $this->purchaseOrderRepository = $purchaseOrderRepository;
        $this->receiveOrderRepository = $receiveOrderRepository;
        $this->receiveOrderItemRepository = $receiveOrderItemRepository;
    }

    /**
     *
     * @param array $request
     * @return array
     * @throws InvalidArgumentException
     */
    public function __invoke(array $request): array
    {
        $receiveOrderRequest = Arr::except($request, 'receive_order_items');
        $receiveOrderItemsRequest = Arr::flatten(Arr::only($request, 'receive_order_items'), 1);

        $receiveOrderRequest['order_number'] = NumberingHelper::generate('receive_orders', 'RO/YY/MM/XXXX');

        $purchaseOrder = $this->getPurchaseOrder($receiveOrderRequest['purchase_order_id']);
        return DB::transaction(function () use ($purchaseOrder, $receiveOrderRequest, $receiveOrderItemsRequest) {
            $receiveOrder = $this->receiveOrderRepository->store($receiveOrderRequest);
            $outstandingValue = 0;
            foreach ($receiveOrderItemsRequest as $receiveOrderItemRequest) {
                if ($receiveOrderItemRequest['quantity'] === 0) continue;
                $purchaseOrderItem = $purchaseOrder->purchaseOrderItems->where('id', $receiveOrderItemRequest['purchase_order_item_id'])->first();
                $receiveOrderItem = $this->storeReceiveOrderItem($receiveOrderItemRequest, $receiveOrder);
                $itemBatch = $this->storeItemBatch($receiveOrder, $receiveOrderItem, $purchaseOrderItem);
                $inventoryTrx = $this->storeInventoryTransaction($receiveOrder, $receiveOrderItem, $itemBatch);
                $item = $this->updateItemStock($receiveOrderItem, $purchaseOrderItem);
                $outstandingValue += $this->outstandingValue($receiveOrderItem, $purchaseOrderItem);
            }
            $purchaseOrderStatus = $this->setPurchaseOrderStatus($purchaseOrder);
            $purchaseOrder = $this->updatePurchaseOrderStatus($purchaseOrder, $purchaseOrderStatus, $outstandingValue);
            return $this->receiveOrderRepository
                ->with(['receiveOrderItems'])
                ->show(['id' => $receiveOrder->id])
                ->toArray();
        });
    }

    /**
     *
     * @param int $purchaseOrderId
     * @return Model
     */
    protected function getPurchaseOrder(int $purchaseOrderId): Model
    {
        return $this->purchaseOrderRepository
            ->with(['purchaseOrderItems', 'contact.detail'])
            ->throw()
            ->show(['id' => $purchaseOrderId]);
    }

    /**
     *
     * @param array $receiveOrderItemRequest
     * @param ReceiveOrder $receiveOrder
     * @return Model
     */
    protected function storeReceiveOrderItem(
        array $receiveOrderItemRequest,
        ReceiveOrder $receiveOrder
    ): Model {
        $receiveOrderItemRequest['receive_order_id'] = $receiveOrder->id;
        return $this->receiveOrderItemRepository->store($receiveOrderItemRequest);
    }

    /**
     *
     * @param ReceiveOrder $receiveOrder
     * @param ReceiveOrderItem $receiveOrderItem
     * @param PurchaseOrderItem $purchaseOrderItem
     * @return Model
     * @throws InvalidArgumentException
     */
    protected function storeItemBatch(
        ReceiveOrder $receiveOrder,
        ReceiveOrderItem $receiveOrderItem,
        PurchaseOrderItem $purchaseOrderItem
    ): Model {
        $request = [
            'item_id' => $purchaseOrderItem->item_id,
            'batch_number' => NumberingHelper::generate('item_batches', '00-YYMM-XXXX'),
            'batch_date' => $receiveOrder->order_date,
            'quantity' => $receiveOrderItem->quantity,
            'cost_per_unit' => $purchaseOrderItem->cost_per_unit,
            'source_type' => ItemBatchReffType::RECEIVE_ORDER_ITEMS->value,
            'source_id' => $receiveOrderItem->id,
        ];
        return $this->itemBatchRepository->store($request);
    }

    protected function storeInventoryTransaction(
        ReceiveOrder $receiveOrder,
        ReceiveOrderItem $receiveOrderItem,
        ItemBatch $itemBatch
    ): Model {
        $request = [
            'item_batch_id' => $itemBatch->id,
            'transaction_date' => $receiveOrder->order_date,
            'type' => Type::IN->value,
            'quantity' => $receiveOrderItem->quantity,
            'ref_type' => InventoryTrxReffType::RECEIVE_ORDER_ITEMS->value,
            'ref_id' => $receiveOrderItem->id,
        ];
        return $this->inventoryTransactionRepository->store($request);
    }

    /**
     *
     * @param ReceiveOrderItem $receiveOrderItem
     * @param PurchaseOrderItem $purchaseOrderItem
     * @return Model
     */
    protected function updateItemStock(
        ReceiveOrderItem $receiveOrderItem,
        PurchaseOrderItem $purchaseOrderItem
    ): Model {
        $where = ['id' => $purchaseOrderItem->item_id];
        $item = $this->itemRepository
            ->throw()
            ->show($where);
        $request = [
            'current_stock' => $item->current_stock + $receiveOrderItem->quantity
        ];
        return $this->itemRepository->update($request, $where);
    }

    /**
     *
     * @param ReceiveOrderItem $receiveOrderItem
     * @param PurchaseOrderItem $purchaseOrderItem
     * @return int|float
     */
    protected function outstandingValue(
        ReceiveOrderItem $receiveOrderItem,
        PurchaseOrderItem $purchaseOrderItem
    ): int|float {
        return $receiveOrderItem->quantity * $purchaseOrderItem->cost_per_unit;
    }


    /**
     *
     * @param PurchaseOrder $purchaseOrder
     * @return ProgressStatus
     */
    protected function setPurchaseOrderStatus(PurchaseOrder $purchaseOrder): ProgressStatus
    {
        $totalItems = $purchaseOrder->purchaseOrderItems->count();
        $completedItems = 0;
        $hasPartial = false;
        foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem) {
            $totalReceived = $purchaseOrderItem->receiveOrderItems->sum('quantity');
            if ($totalReceived >= $purchaseOrderItem->quantity) {
                $completedItems++;
            } elseif ($totalReceived > 0) {
                $hasPartial = true;
            }
        }
        $newStatus = ProgressStatus::DRAFT;
        if ($completedItems === $totalItems && $totalItems > 0) {
            $newStatus = ProgressStatus::RECEIVED;
        } elseif ($hasPartial || $completedItems > 0) {
            $newStatus = ProgressStatus::PARTIALLY_RECEIVED;
        }
        return $newStatus;
    }

    /**
     *
     * @param PurchaseOrder $purchaseOrder
     * @param ProgressStatus $status
     * @param int|float $outstandingValue
     * @return Model
     */
    protected function updatePurchaseOrderStatus(
        PurchaseOrder $purchaseOrder,
        ProgressStatus $status,
        int|float $outstandingValue
    ): Model {
        // $ppnValue = $purchaseOrder->supplier->using_tax ? 0.11 * $outstandingValue : 0;
        $ppnValue = 0;
        return $this->purchaseOrderRepository
            ->update(
                [
                    'status' => $status->value,
                    // 'ppn_percentage' => $purchaseOrder->supplier->using_tax ? 11 : 0,
                    'ppn_percentage' => 0,
                    'ppn_value' => $ppnValue,
                    'outstanding' => $purchaseOrder->outstanding + $outstandingValue + $ppnValue
                ],
                ['id' => $purchaseOrder->id]
            );
    }
}
