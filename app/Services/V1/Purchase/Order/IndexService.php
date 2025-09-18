<?php

namespace App\Services\V1\Purchase\Order;

use App\Repositories\V1\PurchaseOrderRepository;
use Illuminate\Support\Arr;

class IndexService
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
        $isOutstanding = null;
        if (isset($request['is_outstanding']) && $request['is_outstanding'] === true) {
            $isOutstanding = true;
        } elseif (isset($request['is_outstanding']) && $request['is_outstanding'] === false) {
            $isOutstanding = false;
        }
        if (isset($request['length'])) {
            $data = $this->paginate(
                Arr::except($request, ['length', 'page', 'search', 'is_outstanding']),
                $isOutstanding,
                $request['length'],
                $request['page'],
                $request['search'] ?? null
            );
        } else {
            $data = $this->all(Arr::except($request, ['is_outstanding']), $isOutstanding);
        }
        return $data;
    }

    /**
     *
     * @param array $request
     * @param bool $isOutstanding
     * @return array
     */
    protected function all(array $request, ?bool $isOutstanding): array
    {
        if ($isOutstanding === true) {
            return $this->purchaseOrderRepository
                ->with(['contact.detail'])
                ->outstandingOrder($request)
                ->toArray();
        }
        return $this->purchaseOrderRepository
            ->with(['contact.detail'])
            ->all($request)
            ->toArray();
    }

    /**
     *
     * @param array $request
     * @param bool $isOutstanding
     * @param int $length
     * @param int $page
     * @param ?string $search
     * @return array
     */
    protected function paginate(
        array $request,
        ?bool $isOutstanding,
        int $length = 10,
        int $page = 1,
        ?string $search = null
    ): array {
        if ($isOutstanding === true) {
            $query = $this->purchaseOrderRepository
                ->with(['contact.detail'])
                ->paginate($length);
            if ($search) {
                $query = $query->search(['order_number'], $search);
            }
            $data = $query->outstandingOrder($request);
        } else {
            $query = $this->purchaseOrderRepository
                ->with(['contact.detail'])
                ->paginate($length);
            if ($search) {
                $query = $query->search(['order_number'], $search);
            }
            $data = $query->all($request);
        }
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
