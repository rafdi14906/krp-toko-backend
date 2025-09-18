<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class District extends Model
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
     * @return BelongsTo<Regency, Province>
     */
    public function regency()
    {
        return $this->belongsTo(Regency::class, 'regency_code', 'code');
    }

    /**
     *
     * @return HasMany<Province, District>
     */
    public function villages(): HasMany
    {
        return $this->hasMany(Village::class, 'district_code', 'code');
    }
}
