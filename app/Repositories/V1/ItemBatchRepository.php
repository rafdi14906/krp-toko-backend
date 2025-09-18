<?php

namespace App\Repositories\V1;

use App\Models\ItemBatch;

class ItemBatchRepository extends Repository
{
    public function __construct(ItemBatch $itemBatch)
    {
        $this->model = $itemBatch;
    }
}