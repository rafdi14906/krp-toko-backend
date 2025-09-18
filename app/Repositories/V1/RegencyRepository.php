<?php

namespace App\Repositories\V1;

use App\Models\Regency;

class RegencyRepository extends Repository
{
    public function __construct(Regency $regency)
    {
        $this->model = $regency;
    }
}