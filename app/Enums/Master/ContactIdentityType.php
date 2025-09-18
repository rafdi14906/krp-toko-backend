<?php

namespace App\Enums\Master;

enum ContactIdentityType: string
{
    case KTP = 'KTP';
    case PASSPORT = 'Passport';
    case SIM = 'SIM';
    case OTHER = 'Lainnya';
}
