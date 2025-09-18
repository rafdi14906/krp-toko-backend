<?php

namespace App\Repositories\V1;

use App\Models\TaxPolicy;

class TaxPolicyRepository extends Repository
{
    public function __construct(TaxPolicy $taxPolicy)
    {
        parent::__construct($taxPolicy);
    }
}