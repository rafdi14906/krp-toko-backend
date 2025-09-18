<?php

namespace App\Repositories\V1;

use App\Models\ChartOfAccount;

class ChartOfAccountRepository extends Repository
{
    public function __construct(ChartOfAccount $chartOfAccount)
    {
        $this->model = $chartOfAccount;
    }
}