<?php

namespace App\Enums\Master;

enum ItemType: string
{
    case FINISHED_GOOD = 'finished_good';
    case SEMI_FINISHED = 'semi_finished';
    case RAW_MATERIAL = 'raw_material';
}
