<?php

namespace App\Repositories\V1;

use App\Models\Country;

class CountryRepository extends Repository
{
    public function __construct(Country $country)
    {
        $this->model = $country;
    }
}