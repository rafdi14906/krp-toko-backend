<?php

namespace App\Services\V1\Item;

use App\Repositories\V1\ItemRepository;

class DeleteService
{
    protected ItemRepository $itemRepository;
    public function __construct(ItemRepository $itemRepository)
    {
        $this->itemRepository = $itemRepository;
    }

    /**
     *
     * @param array $request
     * @return void
     */
    public function __invoke(array $request): void
    {
        $this->itemRepository->delete($request);
    }
}