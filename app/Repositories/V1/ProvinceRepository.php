<?php

namespace App\Repositories\V1;

use App\Models\Province;

class ProvinceRepository extends Repository
{
    public function __construct(Province $province)
    {
        $this->model = $province;
    }
}