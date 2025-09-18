<?php

namespace App\Models;

use App\Observers\V1\BaseObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([BaseObserver::class])]
class ModuleNumbering extends Model
{
    protected $fillable = [
        'module',
        'prefix',
        'last_number',
        'created_by',
        'updated_by',
    ];
}
