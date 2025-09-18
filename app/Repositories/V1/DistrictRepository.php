<?php

namespace App\Repositories\V1;

use App\Models\District;

class DistrictRepository extends Repository
{
    public function __construct(District $district)
    {
        $this->model = $district;
    }
}