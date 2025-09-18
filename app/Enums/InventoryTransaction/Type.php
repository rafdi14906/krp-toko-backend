<?php

namespace App\Enums\InventoryTransaction;

enum Type: string
{
    case IN = 'IN';
    case OUT = 'OUT';
}
