<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Regency extends Model
{
    protected $primaryKey = 'code';
    public $incrementing = false;

    /**
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'code';
    }

    /**
     *
     * @return BelongsTo<Province, Province>
     */
    public function province()
    {
        return $this->belongsTo(Province::class, 'province_code', 'code');
    }

    /**
     *
     * @return HasMany<Province, Regency>
     */
    public function districts(): HasMany
    {
        return $this->hasMany(District::class, 'regency_code', 'code');
    }
}
