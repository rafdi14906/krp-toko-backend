<?php

namespace App\Enums\InventoryTransaction;

enum ReffType: string
{
    case RECEIVE_ORDER_ITEMS = 'receive_order_items';
    case OUT = 'OUT';
}
