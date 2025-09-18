<?php

namespace App\Repositories\V1;

use App\Models\ModuleNumbering;

class ModuleNumberingRepository extends Repository
{
    public function __construct(ModuleNumbering $moduleNumbering)
    {
        parent::__construct($moduleNumbering);
    }
}