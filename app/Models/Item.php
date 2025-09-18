<?php

namespace App\Models;

use App\Observers\V1\BaseObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy([BaseObserver::class])]
class Item extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'sku',
        'name',
        'alias',
        'unit',
        'type',
        'safety_stock',
        'current_stock',
        'description',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'safety_stock' => 'float',
        'current_stock' => 'float',
    ];

    const TYPE_RAW_MATERIAL = 'raw_material';
    const TYPE_SEMI_FINISHED = 'semi_finished';
    const TYPE_FINISH_GOOD = 'finish_good';

    public function scopeRawMaterials($query)
    {
        return $query->where('type', self::TYPE_RAW_MATERIAL);
    }

    public function scopeSemiFinished($query)
    {
        return $query->where('type', self::TYPE_SEMI_FINISHED);
    }

    public function scopeFinishGoods($query)
    {
        return $query->where('type', self::TYPE_FINISH_GOOD);
    }

    public function price()
    {
        return $this->hasOne(Price::class);
    }
}
