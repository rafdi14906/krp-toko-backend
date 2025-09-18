<?php

namespace App\Services\V1\Item;

use App\Enums\Master\ItemType;
use App\Repositories\V1\ItemRepository;
use ValueError;
use TypeError;

class StoreService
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
     * @throws ValueError
     * @throws TypeError
     */
    public function __invoke(array $request): array
    {
        return $this->itemRepository->store([
            'sku' => $request['sku'],
            'name' => $request['name'],
            'alias' => $request['alias'] ?? null,
            'unit' => $request['unit'],
            'type' => ItemType::from($request['type'])->value,
            'current_stock' => $request['current_stock'] ?? 0,
            'safety_stock' => $request['safety_stock'],
            'description' => $request['description'] ?? null,
        ])->toArray();
    }
}