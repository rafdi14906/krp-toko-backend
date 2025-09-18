<?php

namespace App\Services\V1\Item;

use App\Repositories\V1\ItemRepository;
use Illuminate\Support\Arr;

class IndexService
{
    protected ItemRepository $itemRepository;
    public function __construct(ItemRepository $itemRepository)
    {
        $this->itemRepository = $itemRepository;
    }

    /**
     *
     * @param array $request
     * @return array
     */
    public function __invoke(array $request): array
    {
        $hasPrice = null;
        if (isset($request['has_price']) && $request['has_price'] === true) {
            $hasPrice = true;
        } elseif (isset($request['has_price']) && $request['has_price'] === false) {
            $hasPrice = false;
        }
        if (isset($request['length'])) {
            $data = $this->paginate(Arr::except($request, ['length', 'page', 'has_price']), $hasPrice, $request['length'], $request['page']);
        } else {
            $data = $this->all(Arr::except($request, ['has_price']), $hasPrice);
        }
        return $data;
    }

    /**
     *
     * @param array $request
     * @param bool|null $hasPrice
     * @return array
     */
    protected function all(array $request, bool|null $hasPrice): array
    {
        if ($hasPrice === true) {
            return $this->itemRepository->itemsHasPrice($request)->toArray();
        } elseif ($hasPrice === false) {
            return $this->itemRepository->itemsDoesntHavePrice($request)->toArray();
        }
        return $this->itemRepository->all($request)->toArray();
    }

    /**
     *
     * @param array $request
     * @param bool|null $hasPrice
     * @param int $length
     * @param int $page
     * @return array
     */
    protected function paginate(array $request, bool|null $hasPrice, int $length = 10, int $page = 1): array
    {
        if ($hasPrice === true) {
            $data = $this->itemRepository
                ->paginate($length)
                ->itemsHasPrice($request);
        } elseif ($hasPrice === false) {
            $data = $this->itemRepository
                ->paginate($length)
                ->itemsDoesntHavePrice($request);
        } else {
            $data = $this->itemRepository
                ->paginate($length)
                ->all($request);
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
                'per_page' => (int) $page,
            ],
        ];
    }
}