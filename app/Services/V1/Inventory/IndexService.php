<?php

namespace App\Services\V1\Inventory;

use App\Repositories\V1\InventoryTransactionRepository;
use App\Repositories\V1\ItemRepository;
use Illuminate\Support\Arr;

class IndexService
{
    protected InventoryTransactionRepository $inventoryRepository;
    public function __construct(
        InventoryTransactionRepository $inventoryRepository
    )
    {
        $this->inventoryRepository = $inventoryRepository;
    }

    /**
     *
     * @param array $request
     * @return array
     */
    public function __invoke(array $request): array
    {
        if (isset($request['length'])) {
            $data = $this->paginate(
                Arr::except($request, ['length', 'page', 'search']),
                $request['length'],
                $request['page'],
                $request['search'] ?? null
            );
        } else {
            $data = $this->all(Arr::except($request, []));
        }
        return $data;
    }

    /**
     *
     * @param array $request
     * @return array
     */
    protected function all(array $request): array
    {
        return $this->inventoryRepository
            ->with(['receiveOrderItem.receiveOrder', 'itemBatch.item'])
            ->all($request)
            ->toArray();
    }

    /**
     *
     * @param array $request
     * @param int $length
     * @param int $page
     * @param ?string $search
     * @return array
     */
    protected function paginate(
        array $request,
        int $length = 10,
        int $page = 1,
        ?string $search = null
    ): array {

        $query = $this->inventoryRepository
            ->with(['receiveOrderItem.receiveOrder', 'itemBatch.item'])
            ->paginate($length);
        if ($search) {
            $query = $query->search(['order_number'], $search);
        }
        $data = $query->all($request);
        $totalData = $data->total();
        return [
            'items' => $data->items(),
            'meta' => [
                'total' => $totalData,
                'from' => ($page * $length - $length) + 1,
                'to' => ($page * $length) > $totalData ? $totalData : $page * $length,
                'current_page' => (int) $page,
                'last_page' => (int) ceil($totalData / $length),
                'per_page' => (int) $length,
            ],
        ];
    }
}