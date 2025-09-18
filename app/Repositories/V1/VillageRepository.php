<?php

namespace App\Repositories\V1;

use App\Models\Village;

class VillageRepository extends Repository
{
    public function __construct(Village $village)
    {
        $this->model = $village;
    }
}